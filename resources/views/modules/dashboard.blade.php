<x-app-layout>
    <div class="page-stack">
        @if (session('status'))
            <div class="status-banner">
                {{ session('status') }}
            </div>
        @endif

        <div class="workspace">
            @include('modules.sidebar')

            <div class="workspace-main page-stack">
                <section class="surface-card hero-card">
                    <p class="page-kicker text-muted">{{ $moduleLabel }} Dashboard</p>
                    <h2 class="text-slate-950">{{ $dashboard['title'] }}</h2>
                    <p class="mt-4 text-base text-slate-600">{{ $dashboard['summary'] }}</p>

                    <div class="inline-list">
                        @foreach ($dashboard['focus'] as $item)
                            <span>{{ $item }}</span>
                        @endforeach
                    </div>
                </section>

                <section class="metric-grid">
                    @foreach ($dashboard['metrics'] as $metric)
                        <div class="surface-card metric-card">
                            <p class="page-kicker text-muted">{{ $metric['label'] }}</p>
                            <p class="metric-value text-slate-950">{{ $metric['value'] }}</p>
                            <p class="metric-note">{{ $metric['note'] }}</p>
                        </div>
                    @endforeach
                </section>

                <section class="feature-grid">
                    @foreach ($dashboard['quickLinks'] as $link)
                        <div class="surface-card feature-card">
                            <p class="feature-title text-slate-950">{{ $link['title'] }}</p>
                            <p class="feature-copy">{{ $link['body'] }}</p>

                            <div class="card-footer">
                                <a href="{{ $sectionLinks[$link['section']] ?? route($moduleSlug . '.section', ['section' => $link['section']]) }}" class="secondary-action">
                                    Open {{ $link['title'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </section>

                <section class="surface-card detail-card">
                    <p class="page-kicker text-muted">Module Areas</p>
                    <div class="detail-grid mt-4">
                        @foreach ($sections as $key => $section)
                            @continue($key === 'overview')

                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                <p class="detail-title text-slate-950">{{ $section['label'] }}</p>
                                <p class="mt-3 text-sm text-slate-600">{{ $section['summary'] }}</p>

                                <div class="card-footer">
                                    <a href="{{ $sectionLinks[$key] ?? route($moduleSlug . '.section', ['section' => $key]) }}" class="secondary-action">
                                        View {{ $section['label'] }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
