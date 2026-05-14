<x-app-layout navActive="concepts">

    <div class="max-w-2xl mx-auto">
        <x-page-header
            :title="$domain->name . ' — Modifier le concept'"
            :subtitle="$concept->title"
            :backUrl="route('domains.concepts.index', $domain)"
            backLabel="Retour aux concepts"
        />

        <div class="bg-surface-container border border-outline-variant/30 rounded-xl p-8">
            <form method="POST" action="{{ route('domains.concepts.update', [$domain, $concept]) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="title" :value="__('Titre')" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $concept->title)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <x-input-label for="explanation" :value="__('Explication')" />
                    <textarea id="explanation" name="explanation" rows="6"
                              class="mt-1 block w-full bg-surface-container border border-outline-variant rounded-lg py-3 px-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-body-base placeholder-on-surface-variant/50"
                              required>{{ old('explanation', $concept->explanation) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('explanation')" />
                </div>

                <div>
                    <x-input-label for="difficulty" :value="__('Difficulté')" />
                    <select id="difficulty" name="difficulty"
                            class="mt-1 block w-full bg-surface-container border border-outline-variant rounded-lg py-3 px-4 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                        <option value="junior" {{ old('difficulty', $concept->difficulty) === 'junior' ? 'selected' : '' }}>Junior</option>
                        <option value="mid" {{ old('difficulty', $concept->difficulty) === 'mid' ? 'selected' : '' }}>Mid</option>
                        <option value="senior" {{ old('difficulty', $concept->difficulty) === 'senior' ? 'selected' : '' }}>Senior</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('difficulty')" />
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <x-primary-button>
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        {{ __('Mettre à jour') }}
                    </x-primary-button>
                    <a href="{{ route('domains.concepts.index', $domain) }}" class="text-sm text-on-surface-variant hover:text-on-surface transition-colors">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
