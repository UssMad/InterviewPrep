{{-- Sidebar Navigation Component --}}
@props(['active' => ''])

<aside class="hidden md:flex flex-col h-full p-stack-md gap-stack-sm bg-surface-container-low w-64 border-r border-outline-variant shrink-0">
    {{-- Brand --}}
    <div class="flex items-center gap-3 mb-stack-lg px-2">
        <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-lg">
            IP
        </div>
        <div>
            <h1 class="font-headline text-headline-md font-bold text-on-surface leading-tight">InterviewPrep</h1>
            <p class="text-label-caps text-on-surface-variant">Préparez votre futur</p>
        </div>
    </div>

    {{-- CTA --}}
    <a href="{{ route('domains.create') }}" class="w-full bg-primary text-on-primary rounded-lg py-3 px-4 font-bold flex items-center justify-center gap-2 mb-stack-md hover:opacity-90 transition-opacity text-sm">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
        Nouveau Domaine
    </a>

    {{-- Main Nav --}}
    <nav class="flex-1 flex flex-col gap-1">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors duration-200
                  {{ $active === 'dashboard' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 hover:translate-x-1' }}">
            <span class="material-symbols-outlined" @if($active === 'dashboard') style="font-variation-settings: 'FILL' 1;" @endif>dashboard</span>
            Tableau de bord
        </a>
        <a href="{{ route('domains.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors duration-200
                  {{ $active === 'domains' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 hover:translate-x-1' }}">
            <span class="material-symbols-outlined" @if($active === 'domains') style="font-variation-settings: 'FILL' 1;" @endif>account_tree</span>
            Domaines
        </a>
        <a href="{{ route('concepts.all') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors duration-200
                  {{ $active === 'concepts' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 hover:translate-x-1' }}">
            <span class="material-symbols-outlined" @if($active === 'concepts') style="font-variation-settings: 'FILL' 1;" @endif>psychology</span>
            Concepts
        </a>
        <a href="{{ route('archives.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors duration-200
                  {{ $active === 'archives' ? 'bg-secondary-container text-on-secondary-container font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 hover:translate-x-1' }}">
            <span class="material-symbols-outlined" @if($active === 'archives') style="font-variation-settings: 'FILL' 1;" @endif>inventory_2</span>
            Archives
        </a>
    </nav>

    {{-- Footer --}}
    <div class="mt-auto flex flex-col gap-1 pt-stack-md border-t border-outline-variant/30">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 transition-colors rounded-lg font-medium">
            <span class="material-symbols-outlined">person</span>
            Profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/30 transition-colors rounded-lg font-medium group">
                <span class="material-symbols-outlined group-hover:text-error transition-colors">logout</span>
                <span class="group-hover:text-error transition-colors">Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
