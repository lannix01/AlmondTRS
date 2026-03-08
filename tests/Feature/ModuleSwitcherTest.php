<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleSwitcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_the_module_switcher(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Open Transport')
            ->assertDontSee('Signed in as')
            ->assertSessionMissing('active_module');
    }

    public function test_module_routes_require_switcher_entry_first(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $response = $this->actingAs($user)->get(route('transport.section', ['section' => 'vehicles']));

        $response
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status');
    }

    public function test_user_can_enter_transport_from_switcher(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'super_test@almond.local')->firstOrFail();

        $response = $this->actingAs($user)->post(route('switcher.enter', 'transport'));

        $response
            ->assertRedirect(route('transport.dashboard'))
            ->assertSessionHas('active_module', 'TRANSPORT');

        $this->get(route('transport.dashboard'))
            ->assertOk()
            ->assertSee('Transport operations at a glance')
            ->assertSee('Open Vehicles');
    }

    public function test_user_can_open_rentals_sub_section_after_entering_module(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin_test@almond.local')->firstOrFail();

        $this->actingAs($user)->post(route('switcher.enter', 'rentals'))
            ->assertRedirect(route('rentals.dashboard'));

        $this->get(route('rentals.section', ['section' => 'leases']))
            ->assertOk()
            ->assertSee('Lease register')
            ->assertSee('Save Lease');
    }
}
