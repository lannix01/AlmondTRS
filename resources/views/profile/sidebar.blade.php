@php
    $activeModule = session('active_module');
    $moduleLabel = null;
    $moduleLink = route('dashboard');

    if ($activeModule === 'TRANSPORT') {
        $moduleLabel = 'Transport';
        $moduleLink = route('transport.dashboard');
    } elseif ($activeModule === 'RENTALS') {
        $moduleLabel = 'Rentals';
        $moduleLink = route('rentals.dashboard');
    }
@endphp

<aside class="surface-card workspace-sidebar">
    <p class="page-kicker text-muted">Profile</p>
    <h1 class="mt-4 font-ui text-2xl font-bold text-slate-950">Account</h1>
    <p class="mt-3 text-sm leading-7 text-slate-600">
        Manage your login details and move back to the active workspace without relying on browser navigation.
    </p>

    <div class="sidebar-links">
        <a href="{{ route('dashboard') }}" class="sidebar-link">
            Modules
        </a>

        @if ($moduleLabel)
            <a href="{{ $moduleLink }}" class="sidebar-link">
                Back to {{ $moduleLabel }}
            </a>
        @endif

        <a href="#profile-information" class="sidebar-link">
            Profile Info
        </a>

        <a href="#password-settings" class="sidebar-link">
            Password
        </a>

        <a href="#account-danger" class="sidebar-link">
            Delete Account
        </a>
    </div>
</aside>
