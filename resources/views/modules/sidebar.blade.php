<aside class="surface-card workspace-sidebar">
    <p class="page-kicker text-muted">{{ $moduleLabel }}</p>
    <h1 class="mt-4 font-ui text-2xl font-bold text-slate-950">{{ $moduleLabel }}</h1>
    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $moduleIntro }}</p>

    <div class="sidebar-links">
        <a href="{{ $sectionLinks['overview'] }}" @class([
            'sidebar-link',
            'sidebar-link-active' => $currentSection === 'overview',
        ])>
            Dashboard
        </a>

        @foreach ($sections as $key => $section)
            @continue($key === 'overview')

            <a href="{{ $sectionLinks[$key] ?? route($moduleSlug . '.section', ['section' => $key]) }}" @class([
                'sidebar-link',
                'sidebar-link-active' => $currentSection === $key,
            ])>
                {{ $section['label'] }}
            </a>
        @endforeach
    </div>

    <a href="{{ route('dashboard') }}" class="secondary-action mt-6 w-full">
        Back to Modules
    </a>
</aside>
