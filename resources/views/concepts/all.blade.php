<x-app-layout navActive="concepts">

    <div class="space-y-stack-md">
        <x-page-header
            title="Tous les Concepts"
            subtitle="Vue d'ensemble de tous vos concepts techniques, tous domaines confondus."
        />

        {{-- Filter Bar --}}
        <div class="flex flex-col md:flex-row gap-stack-md justify-between items-start md:items-center">
            <div class="flex items-center gap-2 bg-surface-container-high p-1 rounded-lg border border-outline-variant/30 overflow-x-auto w-full md:w-auto">
                <a href="{{ route('concepts.all') }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ !request('status') ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    Tous
                </a>
                <a href="{{ route('concepts.all', ['status' => 'to_review']) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ request('status') === 'to_review' ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    À revoir
                </a>
                <a href="{{ route('concepts.all', ['status' => 'in_progress']) }}"
                   class="px-3 py-1.5 rounded text-sm font-medium whitespace-nowrap transition-colors {{ request('status') === 'in_progress' ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50' }}">
                    En cours
                </a>
                <a href="{{ route('concepts.all', ['status' => 'mastered']) }}"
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
                        <a href="{{ route('domains.concepts.show', [$concept->domain, $concept]) }}" class="flex items-center gap-4 w-full md:w-auto flex-1">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center shrink-0 border border-outline-variant/30">
                                <span class="material-symbols-outlined text-on-surface-variant">article</span>
                            </div>
                            <div class="flex flex-col">
                                <h3 class="font-bold text-on-surface text-lg group-hover:text-primary transition-colors">{{ $concept->title }}</h3>
                                <p class="text-on-surface-variant text-sm mt-0.5 flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 rounded-full" style="background-color: {{ $concept->domain->color }}"></span>
                                    {{ $concept->domain->name }}
                                </p>
                            </div>
                        </a>

                        {{-- Right: Badges & Actions --}}
                        <div class="flex items-center gap-3 w-full md:w-auto flex-wrap md:flex-nowrap justify-start md:justify-end">
                            <x-difficulty-badge :difficulty="$concept->difficulty" />
                            <x-status-badge :status="$concept->status" />

                            {{-- Status Toggle --}}
                            <form action="{{ route('concepts.updateStatus', [$concept->domain, $concept]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors" title="Changer le statut">
                                    <span class="material-symbols-outlined text-[18px]">sync</span>
                                </button>
                            </form>

                            {{-- View --}}
                            <a href="{{ route('domains.concepts.show', [$concept->domain, $concept]) }}" class="w-8 h-8 rounded-full hover:bg-surface-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors" title="Voir">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="psychology"
                title="Aucun concept"
                message="Vous n'avez pas encore créé de concepts. Commencez par ajouter un domaine, puis ajoutez-y des concepts."
                :actionUrl="route('domains.index')"
                actionLabel="Voir les domaines"
            />
        @endif
    </div>
</x-app-layout>
