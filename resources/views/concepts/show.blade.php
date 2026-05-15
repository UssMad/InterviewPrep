<x-app-layout navActive="concepts">

    <div class="space-y-stack-lg">
        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-stack-md">
            <div>
                <div class="flex items-center gap-stack-sm mb-unit">
                    <span class="text-label-caps font-semibold text-primary uppercase tracking-wider">Concept Technique</span>
                    <span class="text-outline-variant">•</span>
                    <span class="text-label-caps font-semibold text-on-surface-variant uppercase tracking-wider">{{ $domain->name }}</span>
                </div>
                <h2 class="font-display text-display-lg text-on-surface mb-stack-sm">{{ $concept->title }}</h2>
                <div class="flex flex-wrap items-center gap-stack-sm">
                    <x-difficulty-badge :difficulty="$concept->difficulty" />
                    <x-status-badge :status="$concept->status" />

                    {{-- Status Toggle --}}
                    <form action="{{ route('concepts.updateStatus', [$domain, $concept]) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded border border-outline-variant/30 text-on-surface-variant hover:text-primary hover:border-primary/30 transition-colors text-xs font-medium">
                            <span class="material-symbols-outlined text-[14px]">sync</span>
                            Changer statut
                        </button>
                    </form>
                </div>
            </div>
            <div class="flex gap-stack-sm">
                <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}"
                   class="flex items-center gap-unit px-stack-sm py-2 rounded-lg border border-outline-variant text-on-surface-variant hover:text-on-surface hover:border-outline transition-colors text-label-caps font-semibold uppercase">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    Éditer
                </a>
                <a href="{{ route('domains.concepts.index', $domain) }}"
                   class="flex items-center gap-unit px-stack-sm py-2 rounded-lg border border-outline-variant text-on-surface-variant hover:text-on-surface hover:border-outline transition-colors text-label-caps font-semibold uppercase">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Retour
                </a>
            </div>
        </div>

        {{-- Two Column Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            {{-- Left Column: Content --}}
            <div class="lg:col-span-8 flex flex-col gap-stack-md">
                {{-- Explanation Card --}}
                <article class="bg-surface-container border border-white/[0.08] rounded-xl p-stack-lg hover:border-white/[0.15] transition-colors">
                    <h3 class="font-headline text-headline-md text-primary mb-stack-md">Explication</h3>
                    <div class="text-on-surface-variant leading-relaxed whitespace-pre-wrap">{{ $concept->explanation }}</div>
                </article>
            </div>

            {{-- Right Column: AI Panel --}}
            <div class="lg:col-span-4 flex flex-col gap-stack-md">
                {{-- AI Generation Panel --}}
                <x-ai-panel :generateUrl="route('questions.generate', [$domain, $concept])" />

                {{-- Generated Questions --}}
                @if($concept->generatedQuestions->count())
                    <div class="flex flex-col gap-stack-sm">
                        <div class="flex items-center justify-between mb-unit px-unit">
                            <h4 class="text-label-caps font-semibold text-on-surface-variant uppercase tracking-wider">Questions Générées</h4>
                            <span class="text-xs text-outline font-mono">{{ $concept->generatedQuestions->count() }} sessions</span>
                        </div>

                        @foreach ($concept->generatedQuestions as $generation)
                            <div class="bg-surface-container-low border border-white/[0.05] rounded-lg p-stack-sm hover:border-outline-variant transition-colors group">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-mono text-primary">
                                        {{ $generation->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <form method="POST" action="{{ route('questions.destroy', [$domain, $concept, $generation]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-outline hover:text-error transition-colors p-1 opacity-0 group-hover:opacity-100"
                                                title="Supprimer"
                                                onclick="return confirm('Supprimer cette génération ?')">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                                <ol class="space-y-2">
                                    @foreach ($generation->questions as $index => $question)
                                        <li class="flex gap-2 text-sm text-on-surface">
                                            <span class="text-primary font-mono text-xs mt-0.5 shrink-0">Q{{ $index + 1 }}</span>
                                            <span>{{ $question }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-on-surface-variant text-sm">
                        <span class="material-symbols-outlined text-3xl mb-2 block opacity-50">quiz</span>
                        Aucune question générée. Utilisez l'assistant IA ci-dessus.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
