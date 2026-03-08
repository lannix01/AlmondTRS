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
                    <p class="page-kicker text-muted">{{ $moduleLabel }} / {{ $page['label'] }}</p>
                    <h2 class="text-slate-950">{{ $page['title'] }}</h2>
                    <p class="mt-4 text-base text-slate-600">{{ $page['summary'] }}</p>

                    <div class="card-footer">
                        <a href="{{ route($moduleSlug . '.dashboard') }}" class="secondary-action">
                            Return to {{ $moduleLabel }} Dashboard
                        </a>
                    </div>
                </section>

                <section class="feature-grid">
                    @foreach ($page['highlights'] as $highlight)
                        <div class="surface-card feature-card">
                            <p class="page-kicker text-muted">Key Point</p>
                            <p class="feature-copy mt-4 text-slate-800">{{ $highlight }}</p>
                        </div>
                    @endforeach
                </section>

                <section class="detail-grid">
                    @foreach ($page['panels'] as $panel)
                        <div class="surface-card detail-card">
                            <p class="detail-title text-slate-950">{{ $panel['title'] }}</p>
                            <p class="mt-4 text-sm text-slate-600">{{ $panel['body'] }}</p>
                        </div>
                    @endforeach
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
