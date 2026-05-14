<x-app-layout navActive="archives">

    <div class="space-y-stack-lg">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-variant/50 border border-outline-variant/50 mb-stack-md">
                <span class="material-symbols-outlined text-[16px] text-tertiary">inventory_2</span>
                <span class="text-label-caps font-semibold text-on-surface-variant uppercase tracking-wider">Espace de Stockage</span>
            </div>
            <h1 class="font-display text-display-lg text-on-surface mb-stack-sm tracking-tight">Archives</h1>
            <p class="text-body-base text-on-surface-variant leading-relaxed text-lg opacity-80">
                Les concepts archivés sont masqués de vos sessions actives. Ils sont conservés grâce au système de suppression douce, prêts à être restaurés.
            </p>
        </div>

        @if($archivedConcepts->count())
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
                @foreach ($archivedConcepts as $concept)
                    <div class="group relative flex flex-col p-stack-md rounded-xl bg-surface-container border border-white/[0.04] hover:border-white/[0.12] transition-all duration-300 opacity-70 hover:opacity-100 hover:-translate-y-1 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-surface-variant/20 to-transparent pointer-events-none"></div>

                        <div class="relative z-10 flex justify-between items-start mb-stack-md">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 rounded bg-secondary-container/50 text-secondary text-[10px] font-semibold tracking-wider uppercase border border-secondary/20">
                                    {{ $concept->domain->name ?? 'Domaine' }}
                                </span>
                                <x-difficulty-badge :difficulty="$concept->difficulty" />
                            </div>
                            <span class="material-symbols-outlined text-outline-variant text-[20px]">history</span>
                        </div>

                        <div class="relative z-10 flex-1">
                            <h3 class="text-[20px] font-semibold text-on-surface mb-2">{{ $concept->title }}</h3>
                            <p class="text-sm text-on-surface-variant line-clamp-2">{{ Str::limit($concept->explanation, 120) }}</p>
                        </div>

                        <div class="relative z-10 mt-stack-md pt-stack-sm border-t border-outline-variant/20 flex items-center justify-between">
                            <span class="font-mono text-[12px] text-outline">Archivé le {{ $concept->deleted_at->format('d M Y') }}</span>
                            <form method="POST" action="{{ route('archives.restore', $concept->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-primary/30 text-primary text-label-caps font-semibold hover:bg-primary/10 transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-surface-container">
                                    <span class="material-symbols-outlined text-[16px]">restore</span>
                                    Restaurer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="inventory_2"
                title="Votre archive est vide"
                message="C'est le moment de maîtriser de nouveaux concepts ! Les éléments supprimés apparaîtront ici."
                :actionUrl="route('domains.index')"
                actionLabel="Explorer les domaines"
            />
        @endif
    </div>
</x-app-layout>
