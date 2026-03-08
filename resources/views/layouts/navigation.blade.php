@php
    $avatarText = collect(preg_split('/\s+/', trim(Auth::user()->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => \Illuminate\Support\Str::substr($part, 0, 1))
        ->implode('');

    $avatarText = strtoupper($avatarText !== '' ? $avatarText : 'U');
@endphp

<nav class="surface-card topbar" x-data="{ open: false }">
    <div class="topbar-brand-group">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-mark">ALMOND</span>
            <span class="brand-subtitle">Operations</span>
        </a>

        @if (session('active_module'))
            <span class="context-pill">
                {{ \Illuminate\Support\Str::headline(strtolower(session('active_module'))) }}
            </span>
        @endif
    </div>

    <div class="topbar-actions">
        <a href="{{ route('dashboard') }}" @class([
            'topbar-link',
            'topbar-link-active' => request()->routeIs('dashboard'),
        ])>
            Modules
        </a>

        <div class="user-menu" @click.outside="open = false">
            <button type="button" class="avatar-button" @click="open = !open" :aria-expanded="open.toString()">
                <span class="avatar-circle">{{ $avatarText }}</span>
            </button>

            <div
                x-cloak
                x-show="open"
                x-transition.opacity.duration.150ms
                class="surface-card user-menu-panel"
            >
                <div class="user-menu-head">
                    <p class="font-ui text-sm font-semibold text-slate-950">{{ Auth::user()->name }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ Auth::user()->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="user-menu-link">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Log out of Almond now?');">
                    @csrf

                    <button type="submit" class="user-menu-link user-menu-logout">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
