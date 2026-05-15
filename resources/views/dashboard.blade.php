<x-app-layout navActive="dashboard">

    <div class="space-y-stack-lg">
        {{-- Welcome Section --}}
        <section class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h2 class="font-display text-display-lg text-on-surface mb-2">Bonjour, {{ Auth::user()->name }} !</h2>
                <p class="text-on-surface-variant text-lg">Prêt pour votre session d'entraînement technique aujourd'hui ?</p>
            </div>
        </section>

        {{-- Stats Grid --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stat-card
                icon="psychology_alt"
                :label="'Concepts total'"
                :value="$totalConcepts"
                iconColor="text-primary"
                iconBg="bg-primary/10"
            />

            <x-stat-card
                icon="schedule"
                :label="'À revoir'"
                :value="$byStatus['to_review'] ?? 0"
                iconColor="text-tertiary"
                iconBg="bg-tertiary/10"
                :suffix="'concepts'"
            />

            <x-stat-card
                icon="check_circle"
                :label="'Maîtrisés'"
                :value="$byStatus['mastered'] ?? 0"
                iconColor="text-primary"
                iconBg="bg-primary/10"
                :suffix="'concepts'"
            />
        </section>

        {{-- Bento Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Domain Mastery (2 cols) --}}
            <section class="lg:col-span-2 bg-surface-container-low border border-outline-variant/30 rounded-xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-headline text-headline-md font-semibold text-on-surface">Maîtrise par domaine</h3>
                    <a href="{{ route('domains.index') }}" class="text-primary hover:text-primary-fixed-dim text-sm font-medium">Voir tout</a>
                </div>
                <div class="space-y-6">
                    @if ($bestDomain)
                        {{-- Best Domain --}}
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-medium text-on-surface">{{ $bestDomain->name }}</span>
                                @php $bestPct = $bestDomain->concepts_count > 0 ? round(($bestDomain->mastered_count / $bestDomain->concepts_count) * 100) : 0; @endphp
                                <span class="text-primary font-mono text-code-sm">{{ $bestPct }}%</span>
                            </div>
                            <div class="h-2 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $bestPct }}%;"></div>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $bestDomain->mastered_count }} / {{ $bestDomain->concepts_count }} concepts maîtrisés</p>
                        </div>
                    @endif

                    @if ($weakestDomain && (!$bestDomain || $weakestDomain->id !== $bestDomain->id))
                        {{-- Weakest Domain --}}
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-medium text-on-surface">{{ $weakestDomain->name }}</span>
                                @php $weakPct = $weakestDomain->concepts_count > 0 ? round(($weakestDomain->to_review_count / $weakestDomain->concepts_count) * 100) : 0; @endphp
                                <span class="text-error font-mono text-code-sm">{{ 100 - $weakPct }}%</span>
                            </div>
                            <div class="h-2 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full bg-error rounded-full transition-all" style="width: {{ 100 - $weakPct }}%;"></div>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $weakestDomain->to_review_count }} / {{ $weakestDomain->concepts_count }} concepts à revoir</p>
                        </div>
                    @endif

                    @if (!$bestDomain && !$weakestDomain)
                        <p class="text-on-surface-variant text-sm">Aucun domaine avec des concepts pour le moment.</p>
                    @endif
                </div>
            </section>

            {{-- Quick Stats Panel --}}
            <section class="lg:col-span-1 bg-surface-container-low border border-outline-variant/30 rounded-xl p-6 ai-border shadow-lg shadow-primary/5 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 blur-[50px] rounded-full pointer-events-none"></div>
                <div class="flex items-center gap-2 mb-6 relative z-10">
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                    <h3 class="font-headline text-headline-md font-semibold text-on-surface">Résumé</h3>
                </div>
                <div class="space-y-4 relative z-10">
                    <div class="p-3 bg-surface border border-outline-variant/30 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-label-caps font-semibold text-on-surface-variant bg-surface-variant px-2 py-0.5 rounded uppercase tracking-wider">En cours</span>
                        </div>
                        <p class="text-2xl font-bold text-on-surface">{{ $byStatus['in_progress'] ?? 0 }}</p>
                        <p class="text-xs text-on-surface-variant mt-1">concepts en progression</p>
                    </div>
                    <div class="p-3 bg-surface border border-outline-variant/30 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-label-caps font-semibold text-on-surface-variant bg-surface-variant px-2 py-0.5 rounded uppercase tracking-wider">Taux de maîtrise</span>
                        </div>
                        @php $masterPct = $totalConcepts > 0 ? round((($byStatus['mastered'] ?? 0) / $totalConcepts) * 100) : 0; @endphp
                        <p class="text-2xl font-bold text-on-surface">{{ $masterPct }}%</p>
                        <div class="h-1.5 w-full bg-surface-variant rounded-full overflow-hidden mt-2">
                            <div class="h-full bg-primary rounded-full" style="width: {{ $masterPct }}%;"></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
