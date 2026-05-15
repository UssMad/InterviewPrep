{{-- Mobile Bottom Navigation --}}
@props(['active' => ''])

<nav class="md:hidden fixed bottom-0 w-full bg-surface-container-low border-t border-outline-variant/30 flex justify-around items-center py-2 z-50">
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 p-2 {{ $active === 'dashboard' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[24px]">dashboard</span>
        <span class="text-[10px] font-semibold tracking-wide">Board</span>
    </a>
    <a href="{{ route('domains.index') }}" class="flex flex-col items-center gap-1 p-2 {{ $active === 'domains' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[24px]">account_tree</span>
        <span class="text-[10px] font-semibold tracking-wide">Domaines</span>
    </a>
    <a href="{{ route('concepts.all') }}" class="flex flex-col items-center gap-1 p-2 {{ in_array($active, ['concepts', 'concept-detail']) ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[24px]">psychology</span>
        <span class="text-[10px] font-semibold tracking-wide">Concepts</span>
    </a>
    <a href="{{ route('archives.index') }}" class="flex flex-col items-center gap-1 p-2 {{ $active === 'archives' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
        <span class="material-symbols-outlined text-[24px]">inventory_2</span>
        <span class="text-[10px] font-semibold tracking-wide">Archives</span>
    </a>
</nav>
