<?php

use App\Enums\CoupaEnvironment;
use App\Filament\Products\Resources\PunchoutConnections\Pages\CreatePunchoutConnection;
use App\Filament\Products\Resources\PunchoutConnections\Pages\EditPunchoutConnection;
use App\Filament\Products\Resources\PunchoutConnections\Pages\ListPunchoutConnections;
use App\Models\PunchoutConnection;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

beforeEach(function () {
    actingAs(User::factory()->admin()->create());
    filament()->setCurrentPanel('products');
});

it('lists punchout connections', function () {
    $connection = PunchoutConnection::factory()->create([
        'name' => 'ISS Indonesia — Coupa Test',
    ]);

    Livewire::test(ListPunchoutConnections::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$connection])
        ->assertSee('ISS Indonesia — Coupa Test');
});

it('can create a punchout connection', function () {
    Livewire::test(CreatePunchoutConnection::class)
        ->fillForm([
            'name' => 'ISS Indonesia — Coupa Test',
            'environment' => CoupaEnvironment::Test->value,
            'buyer_identity' => 'ISS_ID',
            'buyer_domain' => 'DUNS',
            'supplier_identity' => 'KARCHER_ID',
            'supplier_domain' => 'DUNS',
            'shared_secret' => 'local-test-secret',
            'coupa_base_url' => 'https://test.coupahost.issworld.com',
            'allowed_return_hosts' => ['*.coupahost.com', '*.issworld.com'],
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $connection = PunchoutConnection::query()->firstOrFail();

    expect($connection->name)->toBe('ISS Indonesia — Coupa Test')
        ->and($connection->environment)->toBe(CoupaEnvironment::Test)
        ->and($connection->buyer_identity)->toBe('ISS_ID')
        ->and($connection->supplier_identity)->toBe('KARCHER_ID')
        ->and($connection->shared_secret)->toBe('local-test-secret')
        ->and($connection->allowed_return_hosts)->toBe(['*.coupahost.com', '*.issworld.com'])
        ->and($connection->is_active)->toBeTrue();
});

it('can update a punchout connection', function () {
    $connection = PunchoutConnection::factory()->create();

    Livewire::test(EditPunchoutConnection::class, ['record' => $connection->getRouteKey()])
        ->fillForm([
            'name' => 'ISS Indonesia — Coupa Production',
            'environment' => CoupaEnvironment::Production->value,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $connection->refresh();

    expect($connection->name)->toBe('ISS Indonesia — Coupa Production')
        ->and($connection->environment)->toBe(CoupaEnvironment::Production);
});

it('keeps the existing shared secret when it is left blank on edit', function () {
    $connection = PunchoutConnection::factory()->create([
        'shared_secret' => 'original-secret',
    ]);

    Livewire::test(EditPunchoutConnection::class, ['record' => $connection->getRouteKey()])
        ->fillForm(['shared_secret' => ''])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($connection->refresh()->shared_secret)->toBe('original-secret');
});

it('validates required connection fields', function () {
    Livewire::test(CreatePunchoutConnection::class)
        ->fillForm([
            'name' => null,
            'buyer_identity' => null,
            'supplier_identity' => null,
            'shared_secret' => null,
        ])
        ->call('create')
        ->assertHasFormErrors([
            'name' => 'required',
            'buyer_identity' => 'required',
            'supplier_identity' => 'required',
            'shared_secret' => 'required',
        ]);
});

it('can delete a punchout connection', function () {
    $connection = PunchoutConnection::factory()->create();

    Livewire::test(EditPunchoutConnection::class, ['record' => $connection->getRouteKey()])
        ->callAction(DeleteAction::class)
        ->assertNotified();

    $this->assertDatabaseMissing('punchout_connections', [
        'id' => $connection->id,
    ]);
});

it('renders the punchout connection pages over HTTP', function () {
    $connection = PunchoutConnection::factory()->create();

    get('/catalog/punchout-connections')->assertOk();
    get('/catalog/punchout-connections/create')->assertOk();
    get("/catalog/punchout-connections/{$connection->getRouteKey()}/edit")->assertOk();
});

it('forbids non-admin users from the punchout connection resource', function () {
    actingAs(User::factory()->create());

    get('/catalog/punchout-connections')->assertForbidden();
});
