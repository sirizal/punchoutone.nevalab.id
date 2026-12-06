<?php

namespace App\Support\Cxml;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DOMDocument;
use DOMElement;
use DOMNode;
use InvalidArgumentException;

/**
 * Parsed cXML OrderRequest (purchase order).
 */
final class OrderRequest
{
    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @param  array<string, mixed>  $shipTo
     * @param  array<string, mixed>  $billTo
     * @param  array<string, string>  $headerExtrinsics
     */
    public function __construct(
        public readonly string $payloadId,
        public readonly string $timestamp,
        public readonly ?string $deploymentMode,
        public readonly string $orderId,
        public readonly ?string $requisitionId,
        public readonly ?CarbonInterface $orderDate,
        public readonly string $type,
        public readonly string $currency,
        public readonly float $total,
        public readonly array $shipTo,
        public readonly array $billTo,
        public readonly array $lines,
        public readonly Credential $from,
        public readonly Credential $to,
        public readonly Credential $sender,
        public readonly ?string $sharedSecret,
        public readonly ?int $paymentTermsDays,
        public readonly ?float $shippingAmount,
        public readonly ?string $endUserName,
        public readonly ?string $endUserEmail,
        public readonly array $headerExtrinsics,
        public readonly ?string $customerReference,
    ) {}

    public static function fromDocument(DOMDocument $document): self
    {
        $root = $document->documentElement;
        $payloadId = trim((string) $root?->getAttribute('payloadID'));
        $timestamp = trim((string) $root?->getAttribute('timestamp'));

        if ($payloadId === '' || $timestamp === '') {
            throw new InvalidArgumentException('payloadID dan timestamp wajib diisi.');
        }

        $request = CxmlParser::nodes($document, '/cXML/Request')[0] ?? null;
        $orderRequest = CxmlParser::nodes($document, '/cXML/Request/OrderRequest')[0] ?? null;

        if (! $request instanceof DOMElement || ! $orderRequest instanceof DOMElement) {
            throw new InvalidArgumentException('OrderRequest tidak ditemukan.');
        }

        $header = CxmlParser::nodes($document, 'OrderRequestHeader', $orderRequest)[0] ?? null;

        if (! $header instanceof DOMElement) {
            throw new InvalidArgumentException('OrderRequestHeader tidak ditemukan.');
        }

        $orderId = trim($header->getAttribute('orderID'));

        if ($orderId === '') {
            throw new InvalidArgumentException('orderID wajib diisi.');
        }

        $orderDate = null;

        try {
            $orderDate = $header->getAttribute('orderDate') !== ''
                ? Carbon::parse($header->getAttribute('orderDate'))
                : null;
        } catch (\Throwable) {
            $orderDate = null;
        }

        $lines = [];

        foreach (CxmlParser::nodes($document, 'ItemOut', $orderRequest) as $itemOut) {
            if (! $itemOut instanceof DOMElement) {
                continue;
            }

            $lines[] = [
                'line_number' => (int) ($itemOut->getAttribute('lineNumber') ?: 0),
                'quantity' => (float) ($itemOut->getAttribute('quantity') ?: 0),
                'sku' => CxmlParser::string($document, 'ItemID/SupplierPartID', $itemOut),
                'description' => CxmlParser::string($document, 'ItemDetail/Description', $itemOut),
                'uom' => CxmlParser::string($document, 'ItemDetail/UnitOfMeasure', $itemOut)
                    ?? CxmlParser::string($document, 'UnitOfMeasure', $itemOut),
                'unit_price' => (float) (CxmlParser::string($document, 'ItemDetail/UnitPrice/Money', $itemOut) ?? 0),
                'unspsc' => CxmlParser::string($document, 'ItemDetail/Classification', $itemOut),
                'requested_delivery_date' => self::date($itemOut->getAttribute('requestedDeliveryDate')),
                'line_type' => self::extrinsic($document, 'LineType', $itemOut),
                'external_reference' => self::extrinsic($document, 'external_order_reference', $itemOut),
                'distribution' => self::distribution($document, $itemOut),
                'charge_amount' => self::charge($document, $itemOut),
                'manufacturer_part_id' => CxmlParser::string($document, 'ItemDetail/ManufacturerPartID', $itemOut),
                'manufacturer_name' => CxmlParser::string($document, 'ItemDetail/ManufacturerName', $itemOut),
            ];
        }

        $firstItemOut = CxmlParser::nodes($document, 'ItemOut', $orderRequest)[0] ?? null;

        $currency = ($firstItemOut instanceof DOMNode
            ? CxmlParser::attribute($document, 'ItemDetail/UnitPrice/Money', 'currency', $firstItemOut)
            : null)
            ?? CxmlParser::attribute($document, 'OrderRequestHeader/Total/Money', 'currency', $orderRequest)
            ?? (string) config('coupa.currency', 'IDR');

        $headerExtrinsics = self::headerExtrinsics($document, $orderRequest);
        $paymentTerm = CxmlParser::nodes($document, 'OrderRequestHeader/PaymentTerm', $orderRequest)[0] ?? null;
        $endUser = CxmlParser::nodes($document, "OrderRequestHeader/Contact[@role='endUser']", $orderRequest)[0] ?? null;

        return new self(
            payloadId: $payloadId,
            timestamp: $timestamp,
            deploymentMode: $request->getAttribute('deploymentMode') ?: null,
            orderId: $orderId,
            requisitionId: $header->getAttribute('requisitionID') ?: null,
            orderDate: $orderDate,
            type: $header->getAttribute('type') ?: 'new',
            currency: $currency,
            total: (float) (CxmlParser::string($document, 'OrderRequestHeader/Total/Money', $orderRequest) ?? 0),
            shipTo: CxmlParser::address($document, 'OrderRequestHeader/ShipTo', $orderRequest),
            billTo: CxmlParser::address($document, 'OrderRequestHeader/BillTo', $orderRequest),
            lines: $lines,
            from: self::credential($document, '/cXML/Header/From/Credential'),
            to: self::credential($document, '/cXML/Header/To/Credential'),
            sender: self::credential($document, '/cXML/Header/Sender/Credential'),
            sharedSecret: CxmlParser::string($document, '/cXML/Header/Sender/Credential/SharedSecret'),
            paymentTermsDays: $paymentTerm instanceof DOMElement
                && $paymentTerm->getAttribute('payInNumberOfDays') !== ''
                    ? (int) $paymentTerm->getAttribute('payInNumberOfDays')
                    : null,
            shippingAmount: self::money($document, 'OrderRequestHeader/Shipping/Money', $orderRequest),
            endUserName: $endUser instanceof DOMNode
                ? CxmlParser::string($document, 'Name', $endUser)
                : null,
            endUserEmail: $endUser instanceof DOMNode
                ? CxmlParser::string($document, 'Email', $endUser)
                : null,
            headerExtrinsics: $headerExtrinsics,
            customerReference: self::nullable($headerExtrinsics['supplierklantreference'] ?? null),
        );
    }

    /**
     * @return array<string, string>
     */
    private static function headerExtrinsics(DOMDocument $document, DOMNode $orderRequest): array
    {
        $extrinsics = [];

        foreach (CxmlParser::nodes($document, 'OrderRequestHeader/Extrinsic', $orderRequest) as $extrinsic) {
            if (! $extrinsic instanceof DOMElement) {
                continue;
            }

            $name = trim($extrinsic->getAttribute('name'));

            if ($name === '') {
                continue;
            }

            $extrinsics[$name] = trim((string) $extrinsic->nodeValue);
        }

        return $extrinsics;
    }

    private static function extrinsic(DOMDocument $document, string $name, DOMNode $itemOut): ?string
    {
        $node = CxmlParser::nodes(
            $document,
            "ItemDetail/Extrinsic[@name='{$name}']",
            $itemOut,
        )[0] ?? null;

        if (! $node instanceof DOMNode) {
            return null;
        }

        return self::nullable(trim((string) $node->nodeValue));
    }

    /**
     * @return array{accounting_name: ?string, segments: array<int, array{type: ?string, id: ?string, description: ?string}>}
     */
    private static function distribution(DOMDocument $document, DOMNode $itemOut): array
    {
        $accounting = CxmlParser::nodes($document, 'Distribution/Accounting', $itemOut)[0] ?? null;

        if (! $accounting instanceof DOMElement) {
            return [];
        }

        $segments = [];

        foreach (CxmlParser::nodes($document, 'Segment', $accounting) as $segment) {
            if (! $segment instanceof DOMElement) {
                continue;
            }

            $segments[] = [
                'type' => self::nullable($segment->getAttribute('type')),
                'id' => self::nullable($segment->getAttribute('id')),
                'description' => self::nullable($segment->getAttribute('description')),
            ];
        }

        return [
            'accounting_name' => self::nullable($accounting->getAttribute('name')),
            'segments' => $segments,
        ];
    }

    private static function charge(DOMDocument $document, DOMNode $itemOut): ?float
    {
        $money = self::money($document, 'Distribution/Charge/Money', $itemOut);

        return $money;
    }

    private static function money(DOMDocument $document, string $expression, DOMNode $context): ?float
    {
        $value = CxmlParser::string($document, $expression, $context);

        return $value === null ? null : (float) $value;
    }

    private static function date(?string $value): ?CarbonInterface
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function nullable(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private static function credential(DOMDocument $document, string $expression): Credential
    {
        $node = CxmlParser::nodes($document, $expression)[0] ?? null;

        if (! $node instanceof DOMElement) {
            throw new InvalidArgumentException('Kredensial cXML tidak lengkap.');
        }

        $identity = CxmlParser::string($document, 'Identity', $node);

        if ($identity === null) {
            throw new InvalidArgumentException('Identity cXML tidak lengkap.');
        }

        return new Credential(
            domain: trim($node->getAttribute('domain')),
            identity: $identity,
        );
    }
}
