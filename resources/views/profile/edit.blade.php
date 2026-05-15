<x-app-layout navActive="profile">
    <x-page-header
        title="Paramètres du profil"
        subtitle="Gérez les informations de votre compte et la sécurité."
    />

    <div class="space-y-6">
        <div class="p-8 bg-surface-container border border-outline-variant/30 rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-8 bg-surface-container border border-outline-variant/30 rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-8 bg-surface-container border border-outline-variant/30 rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
