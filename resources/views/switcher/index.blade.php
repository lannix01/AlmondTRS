<x-app-layout>
    <div class="switcher-shell">
        @if (session('status'))
            <div class="status-banner">
                {{ session('status') }}
            </div>
        @endif

        <div class="switcher-grid">
            @if (Auth::user()->can('transport.view'))
                <form method="POST" action="{{ route('switcher.enter', 'transport') }}" class="surface-card switcher-card">
                    @csrf

                    <p class="page-kicker text-muted">Transport</p>
                    <h1 class="switcher-title text-slate-950">Fleet Dashboard</h1>
                    <p class="switcher-copy">
                        Vehicles, routes, drivers, assignments, collections, and transport reports.
                    </p>

                    <div class="switcher-list">
                        <span>Vehicle registry and route setup</span>
                        <span>Daily assignments and crew control</span>
                        <span>Collection follow-up and reports</span>
                    </div>

                    <div class="mt-auto pt-8">
                        <button type="submit" class="primary-action w-full">
                            Open Transport
                        </button>
                    </div>
                </form>
            @endif

            @if (Auth::user()->can('rentals.view'))
                <form method="POST" action="{{ route('switcher.enter', 'rentals') }}" class="surface-card switcher-card">
                    @csrf

                    <p class="page-kicker text-muted">Rentals</p>
                    <h1 class="switcher-title text-slate-950">Property Dashboard</h1>
                    <p class="switcher-copy">
                        Properties, units, leases, rent tracking, occupancy, and rental reports.
                    </p>

                    <div class="switcher-list">
                        <span>Property and unit setup</span>
                        <span>Occupants, leases, and rent cycles</span>
                        <span>Arrears review and monthly reporting</span>
                    </div>

                    <div class="mt-auto pt-8">
                        <button type="submit" class="primary-action w-full">
                            Open Rentals
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
