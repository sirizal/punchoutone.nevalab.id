<?php

namespace App\Services\Coupa;

use App\Enums\CoupaLineConfirmationStatus;
use App\Enums\CoupaOrderStatus;
use App\Exceptions\CoupaAuthenticationException;
use App\Models\CoupaOrder;
use App\Models\Product;
use App\Models\PunchoutConnection;
use App\Support\Cxml\OrderRequest;
use App\Support\Cxml\OrderResponseBuilder;
use DOMDocument;
use Illuminate\Support\Facades\DB;

final class CoupaOrderService
{
    public function __construct(
        private readonly CoupaConnectionResolver $resolver,
    ) {}

    /**
     * @throws CoupaAuthenticationException
     */
    public function ingest(DOMDocument $document, string $rawPayload): CoupaOrder
    {
        $request = OrderRequest::fromDocument($document);

        $connection = $this->resolver->resolve($request->deploymentMode, $request->from, $request->to);

        if ($connection === null) {
            throw new CoupaAuthenticationException('Koneksi Coupa tidak ditemukan.', 404);
        }

        $this->assertCredentials($connection, $request);

        return DB::transaction(function () use ($request, $rawPayload, $connection): CoupaOrder {
            $order = CoupaOrder::query()->firstOrNew([
                'punchout_connection_id' => $connection->id,
                'order_id' => $request->orderId,
            ]);

            if (! $order->exists) {
                $order->status = CoupaOrderStatus::Received;
            }

            if ($request->type === 'cancel') {
                $order->status = CoupaOrderStatus::Cancelled;
            }

            $order->fill([
                'requisition_id' => $request->requisitionId,
                'payload_id' => $request->payloadId,
                'deployment_mode' => $connection->environment->value,
                'order_date' => $request->orderDate,
                'type' => $request->type,
                'currency' => $request->currency,
                'total' => $request->total,
                'shipping_amount' => $request->shippingAmount,
                'payment_terms_days' => $request->paymentTermsDays,
                'end_user_name' => $request->endUserName,
                'end_user_email' => $request->endUserEmail,
                'header_extrinsics' => $request->headerExtrinsics ?: null,
                'customer_reference' => $request->customerReference,
                'ship_to' => $request->shipTo ?: null,
                'bill_to' => $request->billTo ?: null,
                'raw_request' => $rawPayload,
            ])->save();

            $lineNumbers = [];

            foreach ($request->lines as $line) {
                $lineNumber = (int) $line['line_number'];
                $lineNumbers[] = $lineNumber;

                $product = $this->matchProduct($line['sku']);

                $order->lines()->updateOrCreate(
                    ['line_number' => $lineNumber],
                    [
                        'product_id' => $product?->id,
                        'sku' => $line['sku'],
                        'description' => $line['description'],
                        'quantity' => (float) $line['quantity'],
                        'uom' => $line['uom'] ?? 'EA',
                        'unit_price' => (float) $line['unit_price'],
                        'line_total' => round((float) $line['quantity'] * (float) $line['unit_price'], 2),
                        'unspsc' => $line['unspsc'],
                        'requested_delivery_date' => $line['requested_delivery_date'],
                        'line_type' => $line['line_type'],
                        'external_reference' => $line['external_reference'],
                        'distribution' => $line['distribution'] ?: null,
                        'charge_amount' => $line['charge_amount'],
                        'manufacturer_part_id' => $line['manufacturer_part_id'],
                        'manufacturer_name' => $line['manufacturer_name'],
                        'confirmation_status' => CoupaLineConfirmationStatus::Pending,
                    ],
                );
            }

            if ($request->type !== 'cancel') {
                $order->lines()->whereNotIn('line_number', $lineNumbers)->delete();
            }

            return $order->refresh()->load('lines');
        });
    }

    public function response(PunchoutConnection $connection): string
    {
        return OrderResponseBuilder::build($connection);
    }

    private function matchProduct(?string $sku): ?Product
    {
        if (blank($sku)) {
            return null;
        }

        return Product::query()
            ->whereRaw('lower(sku) = lower(?)', [$sku])
            ->first();
    }

    private function assertCredentials(PunchoutConnection $connection, OrderRequest $request): void
    {
        $valid = $request->from->matches($connection->buyer_domain, $connection->buyer_identity)
            && $request->to->matches($connection->supplier_domain, $connection->supplier_identity)
            && filled($request->sharedSecret)
            && hash_equals($connection->shared_secret, (string) $request->sharedSecret);

        if (! $valid) {
            throw new CoupaAuthenticationException('Kredensial Coupa tidak valid.', 401);
        }
    }
}
