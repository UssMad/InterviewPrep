<x-app-layout navActive="domains">

    <div class="max-w-2xl mx-auto">
        <x-page-header
            title="Nouveau domaine"
            subtitle="Ajoutez un nouveau domaine de connaissances techniques."
            :backUrl="route('domains.index')"
            backLabel="Retour aux domaines"
        />

        <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-8">
            <form method="POST" action="{{ route('domains.store') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Nom du domaine')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus placeholder="Ex: Laravel, PHP OOP, MySQL..." />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="color" :value="__('Couleur')" />
                    <div class="flex items-center gap-4 mt-1">
                        <input type="color" id="color-picker" value="{{ old('color', '#cfbcff') }}" class="w-12 h-12 rounded-lg border border-outline-variant cursor-pointer bg-transparent" oninput="document.getElementById('color').value = this.value">
                        <x-text-input id="color" name="color" type="text" class="block flex-1" :value="old('color', '#cfbcff')" required placeholder="#cfbcff" oninput="document.getElementById('color-picker').value = this.value" />
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('color')" />
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <x-primary-button>
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        {{ __('Créer') }}
                    </x-primary-button>
                    <a href="{{ route('domains.index') }}" class="text-sm text-on-surface-variant hover:text-on-surface transition-colors">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
