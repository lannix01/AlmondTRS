<x-app-layout>
    <div class="page-stack">
        <div class="workspace">
            @include('profile.sidebar')

            <div class="workspace-main page-stack">
                <section id="profile-information" class="surface-card detail-card">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section id="password-settings" class="surface-card detail-card">
                    @include('profile.partials.update-password-form')
                </section>

                <section id="account-danger" class="surface-card detail-card">
                    @include('profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
