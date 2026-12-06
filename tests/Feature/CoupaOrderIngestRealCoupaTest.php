<?php

use App\Models\CoupaOrder;
use App\Models\CoupaOrderLine;
use App\Models\Product;
use App\Models\PunchoutConnection;
use App\Support\Cxml\Credential;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function realCoupaOrderPayload(): string
{
    return (string) file_get_contents(base_path('tests/Fixtures/cxml/order_request_real_coupa.xml'));
}

it('ingests the real Coupa OrderRequest format', function () {
    $connection = PunchoutConnection::factory()->create([
        'environment' => 'test',
        'buyer_domain' => 'DUNS',
        'buyer_identity' => 'ISS_ID',
        'supplier_domain' => 'DUNS',
        'supplier_identity' => 'karcher_id',
        'shared_secret' => 'local-test-secret',
    ]);

    $product = Product::factory()->create([
        'sku' => 'hd-5-11-p-15209600',
        'name' => 'High-pressure cleaner HD 5/11 P',
        'selling_price' => 6000000,
    ]);

    $response = $this->call(
        'POST',
        '/cxml/order',
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'text/xml', 'HTTP_ACCEPT' => 'text/xml'],
        realCoupaOrderPayload(),
    );

    $response->assertOk();
    $response->assertSee('<Status code="200"', escape: false);

    $order = CoupaOrder::query()->where('order_id', 'ID0001322600')->firstOrFail();

    expect($order->punchout_connection_id)->toBe($connection->id)
        ->and($order->deployment_mode)->toBe('test')
        ->and($order->type)->toBe('new')
        ->and($order->currency)->toBe('IDR')
        ->and((float) $order->total)->toBe(6000000.0)
        ->and((float) $order->shipping_amount)->toBe(0.0)
        ->and($order->payment_terms_days)->toBe(45)
        ->and($order->end_user_name)->toBe('END USER 1')
        ->and($order->end_user_email)->toBe('P2PGlobalSupport+ID_5@group.issworld.com')
        ->and($order->customer_reference)->toBeNull()
        ->and($order->header_extrinsics)->toHaveKey('supplierklantreference');

    expect($order->ship_to['address_id'])->toBe('CU0032_S0007')
        ->and($order->ship_to['iso_country_code'])->toBe('ID')
        ->and($order->ship_to['name'])->toBe('PT. ISS INDONESIA')
        ->and($order->ship_to['deliver_to'])->toBe('END USER 1')
        ->and($order->ship_to['street_lines'])->toHaveCount(2)
        ->and($order->ship_to['city'])->toBe('Karawang')
        ->and($order->ship_to['state'])->toBeNull()
        ->and($order->ship_to['postal_code'])->toBe('41361')
        ->and($order->ship_to['country'])->toBe('Indonesia')
        ->and($order->ship_to['country_code'])->toBe('ID')
        ->and($order->ship_to['email'])->toBe('P2PGlobalSupport+ID_5@group.issworld.com');

    expect($order->bill_to['name'])->toBe('PT. ISS INDONESIA')
        ->and($order->bill_to['street_lines'])->toHaveCount(3)
        ->and($order->bill_to['city'])->toBe('Tangerang Selatan')
        ->and($order->bill_to['state'])->toBe('BT')
        ->and($order->bill_to['postal_code'])->toBe('15229')
        ->and($order->bill_to['country_code'])->toBe('ID');

    $line = CoupaOrderLine::query()->where('coupa_order_id', $order->id)->firstOrFail();

    expect($line->sku)->toBe('hd-5-11-p-15209600')
        ->and($line->product_id)->toBe($product->id)
        ->and((float) $line->quantity)->toBe(1.0)
        ->and((float) $line->unit_price)->toBe(6000000.0)
        ->and((float) $line->line_total)->toBe(6000000.0)
        ->and($line->uom)->toBe('PCS')
        ->and($line->unspsc)->toBe('47121805')
        ->and($line->requested_delivery_date?->toDateString())->toBe('2026-12-31')
        ->and($line->line_type)->toBe('Quantity')
        ->and($line->external_reference)->toBeNull()
        ->and($line->charge_amount)->toBe('6000000.00')
        ->and($line->manufacturer_part_id)->toBeNull()
        ->and($line->manufacturer_name)->toBeNull();

    expect($line->distribution['accounting_name'])
        ->toContain('ISS-00027_ALFA LAVAL INDONESIA, PT-S0001')
        ->and($line->distribution['segments'])->toHaveCount(8)
        ->and($line->distribution['segments'][0]['type'])->toBe('Job')
        ->and($line->distribution['segments'][0]['id'])->toBe('ISS-00027')
        ->and($line->distribution['segments'][7]['type'])->toBe('GL')
        ->and($line->distribution['segments'][7]['id'])->toBe('1200500');
});

it('rejects the real order when the shared secret does not match', function () {
    PunchoutConnection::factory()->create([
        'environment' => 'test',
        'shared_secret' => 'another-secret',
    ]);

    $response = $this->call(
        'POST',
        '/cxml/order',
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'text/xml'],
        realCoupaOrderPayload(),
    );

    $response->assertUnauthorized();
    $this->assertDatabaseMissing('coupa_orders', ['order_id' => 'ID0001322600']);
});

it('matches credentials regardless of domain/identity orientation and case', function () {
    $credential = new Credential('ISS_ID', 'DUNS');

    expect($credential->matches('DUNS', 'ISS_ID'))->toBeTrue()
        ->and($credential->matches('duns', 'iss_id'))->toBeTrue()
        ->and($credential->matches('DUNS', 'OTHER'))->toBeFalse();
});
