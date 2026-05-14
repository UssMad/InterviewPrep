{{-- Top Bar Component (Glassmorphic) --}}
<header class="bg-surface/70 backdrop-blur-xl sticky top-0 z-50 border-b border-outline-variant flex justify-between items-center px-gutter py-stack-sm w-full h-16">
    {{-- Mobile Brand --}}
    <div class="md:hidden flex items-center gap-3">
        <h1 class="font-headline text-headline-md font-bold text-on-surface">InterviewPrep</h1>
    </div>

    {{-- Desktop Search --}}
    <div class="hidden md:flex flex-1 max-w-md ml-4 relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input type="text"
               class="w-full bg-surface-container-high border border-outline-variant/50 rounded-full py-2 pl-10 pr-4 text-on-surface placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm outline-none"
               placeholder="Rechercher concepts, domaines...">
    </div>

    {{-- Right Actions --}}
    <div class="flex items-center gap-4 ml-auto">
        <a href="{{ route('profile.edit') }}" class="text-on-surface-variant hover:bg-surface-variant/50 hover:text-on-surface transition-all active:scale-95 duration-200 w-10 h-10 rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined">settings</span>
        </a>
        <div class="flex items-center gap-2 ml-2">
            <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container text-sm font-bold border border-outline-variant">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <span class="hidden md:block text-sm text-on-surface font-medium">{{ Auth::user()->name }}</span>
        </div>
    </div>
</header>
