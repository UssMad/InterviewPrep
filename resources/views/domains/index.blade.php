<x-app-layout navActive="domains">

    <div class="space-y-stack-lg">
        <x-page-header
            title="Mes Domaines"
            subtitle="Gérez vos sujets d'étude et suivez votre progression globale."
            :actionUrl="route('domains.create')"
            actionLabel="Nouveau Domaine"
        />

        {{-- Domains Grid --}}
        @if($domains->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-stack-md">
                @foreach ($domains as $domain)
                    <div class="bg-surface-container-low border border-white/10 rounded-xl p-stack-md flex flex-col gap-stack-md card-hover cursor-pointer group relative">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center group-hover:opacity-80 transition-colors">
                                <span class="inline-block w-6 h-6 rounded-full" style="background-color: {{ $domain->color }}"></span>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('domains.edit', $domain) }}" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors" title="Modifier">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="{{ route('domains.destroy', $domain) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce domaine et tous ses concepts ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full hover:bg-error/10 flex items-center justify-center text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <a href="{{ route('domains.concepts.index', $domain) }}" class="flex-1">
                            <h3 class="text-[20px] font-bold text-on-surface mb-1 group-hover:text-primary transition-colors">{{ $domain->name }}</h3>
                            <p class="font-mono text-code-sm text-on-surface-variant">{{ $domain->concepts_count }} concepts</p>
                        </a>

                        <div class="mt-auto pt-stack-sm">
                            <div class="flex justify-between text-label-caps font-semibold text-on-surface-variant mb-2 uppercase tracking-wider">
                                <span>Progression</span>
                                <span>{{ $domain->mastered_count ?? 0 }}/{{ $domain->concepts_count }} Maîtrisés</span>
                            </div>
                            @php $pct = $domain->concepts_count > 0 ? round(($domain->mastered_count / $domain->concepts_count) * 100) : 0; @endphp
                            <div class="h-1 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all" style="width: {{ $pct }}%; background-color: {{ $domain->color }}"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="account_tree"
                title="Aucun domaine"
                message="Commencez par créer un domaine pour organiser vos concepts techniques."
                :actionUrl="route('domains.create')"
                actionLabel="Créer un domaine"
            />
        @endif
    </div>
</x-app-layout>
