<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\TransportRoute;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_keeps_module_navigation_available(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'TRANSPORT'])
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Back to Transport')
            ->assertSee('Modules');
    }

    public function test_transport_resources_can_be_created_and_listed(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'TRANSPORT'])
            ->post(route('transport.vehicles.store'), [
                'plate_number' => 'KDA 123A',
                'account_number' => 'TRS-001',
                'category' => 'PSV',
                'status' => 'ACTIVE',
                'brand' => 'Isuzu',
                'model' => 'NQR',
                'seat_count' => 14,
            ])
            ->assertRedirect(route('transport.vehicles.index'));

        $vehicle = Vehicle::query()->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'TRANSPORT'])
            ->post(route('transport.routes.store'), [
                'code' => 'R001',
                'name' => 'Town Shuttle',
                'origin' => 'CBD',
                'destination' => 'Westlands',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('transport.routes.index'));

        $route = TransportRoute::query()->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'TRANSPORT'])
            ->post(route('transport.assignments.store'), [
                'vehicle_id' => $vehicle->id,
                'route_id' => $route->id,
                'driver_name' => 'John Driver',
                'assistant_name' => 'Mary Assist',
                'target_amount' => '3500',
                'starts_at' => '2026-03-03T08:00',
                'ends_at' => '2026-03-03T18:00',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('transport.assignments.index'));

        $this->assertDatabaseHas('vehicles', [
            'company_id' => $user->company_id,
            'plate_number' => 'KDA 123A',
        ]);

        $this->assertDatabaseHas('transport_routes', [
            'company_id' => $user->company_id,
            'code' => 'R001',
        ]);

        $this->assertDatabaseHas('vehicle_assignments', [
            'company_id' => $user->company_id,
            'vehicle_id' => $vehicle->id,
            'driver_name' => 'John Driver',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($user)
            ->withSession(['active_module' => 'TRANSPORT'])
            ->get(route('transport.assignments.index'))
            ->assertOk()
            ->assertSee('John Driver')
            ->assertSee('KDA 123A');
    }

    public function test_rentals_resources_can_be_created_and_listed(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'RENTALS'])
            ->post(route('rentals.properties.store'), [
                'code' => 'ALM-001',
                'name' => 'Skyline Court',
                'category' => 'RESIDENTIAL',
                'location' => 'Nairobi',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('rentals.properties.index'));

        $property = Property::query()->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'RENTALS'])
            ->post(route('rentals.units.store'), [
                'property_id' => $property->id,
                'code' => 'A1',
                'account_number' => 'RNT-001',
                'monthly_rent' => '25000',
                'deposit_amount' => '25000',
                'status' => 'VACANT',
            ])
            ->assertRedirect(route('rentals.units.index'));

        $unit = Unit::query()->firstOrFail();

        $this->actingAs($user)
            ->withSession(['active_module' => 'RENTALS'])
            ->post(route('rentals.leases.store'), [
                'property_id' => $unit->property_id,
                'unit_id' => $unit->id,
                'occupant_name' => 'Jane Tenant',
                'occupant_phone' => '+254700000000',
                'start_date' => '2026-03-03',
                'due_day' => 5,
                'rent_amount' => '25000',
                'deposit_amount' => '25000',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('rentals.leases.index'));

        $this->assertDatabaseHas('properties', [
            'company_id' => $user->company_id,
            'code' => 'ALM-001',
        ]);

        $this->assertDatabaseHas('units', [
            'company_id' => $user->company_id,
            'code' => 'A1',
        ]);

        $this->assertDatabaseHas('leases', [
            'company_id' => $user->company_id,
            'unit_id' => $unit->id,
            'occupant_name' => 'Jane Tenant',
            'status' => 'ACTIVE',
        ]);

        $this->assertDatabaseHas('units', [
            'id' => $unit->id,
            'status' => 'OCCUPIED',
        ]);

        $this->actingAs($user)
            ->withSession(['active_module' => 'RENTALS'])
            ->get(route('rentals.leases.index'))
            ->assertOk()
            ->assertSee('Jane Tenant')
            ->assertSee('A1');
    }
}
