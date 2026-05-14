<x-app-layout navActive="concepts">

    <div class="space-y-stack-md">
        <x-page-header
            :title="$domain->name . ' — Concepts'"
            subtitle="Gérez et suivez vos concepts pour ce domaine."
            :actionUrl="route('domains.concepts.create', $domain)"
            actionLabel="Nouveau concept"
            :backUrl="route('domains.index')"
            backLabel="Retour aux domaines"
        />

        {{-- Filter Bar --}}
        <div class="flex flex-col md:flex-row gap-stack-md justify-between items-start md:items-center">
            <div class="flex items-center gap-2 bg-surface-container-high p-1 rounded-lg border border-outline-variant/30 overflow-x-auto w-full md:w-auto">
                <a href="{{ route('domains.concepts.index', $domain) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ !request('status') ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    Tous
                </a>
                <a href="{{ route('domains.concepts.index', [$domain, 'status' => 'to_review']) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ request('status') === 'to_review' ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    À revoir
                </a>
                <a href="{{ route('domains.concepts.index', [$domain, 'status' => 'in_progress']) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ request('status') === 'in_progress' ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    En cours
                </a>
                <a href="{{ route('domains.concepts.index', [$domain, 'status' => 'mastered']) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ request('status') === 'mastered' ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    Maîtrisé
                </a>
            </div>
        </div>

        {{-- Concept List --}}
        @if($concepts->count())
            <div class="grid grid-cols-1 gap-unit">
                @foreach ($concepts as $concept)
                    <div class="group bg-surface-container-low border border-outline-variant/20 hover:border-primary/50 rounded-xl p-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all hover:bg-surface-container-highest/30">
                        {{-- Left: Info --}}
                        <a href="{{ route('domains.concepts.show', [$domain, $concept]) }}" class="flex items-center gap-4 w-full md:w-auto flex-1">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0 border border-outline-variant/30">
                                <span class="material-symbols-outlined text-on-surface-variant">article</span>
                            </div>
                            <div class="flex flex-col">
                                <h3 class="font-bold text-on-surface text-lg group-hover:text-primary transition-colors">{{ $concept->title }}</h3>
                                <p class="text-on-surface-variant text-sm mt-0.5">{{ $domain->name }}</p>
                            </div>
                        </a>

                        {{-- Right: Badges & Actions --}}
                        <div class="flex items-center gap-3 w-full md:w-auto flex-wrap md:flex-nowrap justify-start md:justify-end">
                            <x-difficulty-badge :difficulty="$concept->difficulty" />
                            <x-status-badge :status="$concept->status" />

                            {{-- Status Toggle --}}
                            <form action="{{ route('concepts.updateStatus', [$domain, $concept]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors" title="Changer le statut">
                                    <span class="material-symbols-outlined text-[18px]">sync</span>
                                </button>
                            </form>

                            {{-- Edit --}}
                            <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors" title="Modifier">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('domains.concepts.destroy', [$domain, $concept]) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce concept ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full hover:bg-error/10 flex items-center justify-center text-on-surface-variant hover:text-error transition-colors" title="Supprimer">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="psychology"
                title="Aucun concept"
                message="Ajoutez votre premier concept pour ce domaine et commencez à structurer vos connaissances."
                :actionUrl="route('domains.concepts.create', $domain)"
                actionLabel="Ajouter un concept"
            />
        @endif
    </div>
</x-app-layout>
