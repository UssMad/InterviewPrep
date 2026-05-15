{{-- AI Panel Component --}}
@props(['generateUrl', 'concept' => null])

<div class="bg-surface/70 backdrop-blur-xl border border-white/10 rounded-xl p-stack-md shadow-[0_0_40px_rgba(103,80,164,0.05)] relative overflow-hidden group">
    {{-- AI Glow Effect --}}
    <div class="absolute -top-24 -right-24 w-48 h-48 bg-inverse-primary/20 rounded-full blur-[60px] pointer-events-none group-hover:bg-inverse-primary/30 transition-colors duration-500"></div>

    <div class="relative z-10">
        <div class="flex items-center gap-stack-sm mb-stack-md">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-container to-tertiary-container flex items-center justify-center text-on-primary-container shadow-inner shadow-white/20">
                <span class="material-symbols-outlined text-[18px]">smart_toy</span>
            </div>
            <h3 class="text-[18px] font-bold text-on-surface">Assistant IA</h3>
        </div>

        <p class="text-sm text-on-surface-variant mb-stack-md">
            Générez des questions d'entretien ciblées basées sur ce concept pour tester vos connaissances.
        </p>

        <form method="POST" action="{{ $generateUrl }}">
            @csrf
            <button type="submit"
                    class="w-full bg-primary text-on-primary hover:bg-primary-fixed-dim transition-colors py-3 rounded-lg font-bold flex items-center justify-center gap-stack-sm group/btn relative overflow-hidden">
                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover/btn:translate-y-0 transition-transform duration-300 ease-out"></div>
                <span class="material-symbols-outlined relative z-10">auto_awesome</span>
                <span class="relative z-10">Générer des questions</span>
            </button>
        </form>
    </div>
</div>
