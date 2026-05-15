{{-- Stat Card Component --}}
@props(['icon', 'iconColor' => 'text-primary', 'iconBg' => 'bg-primary/10', 'label', 'value', 'suffix' => null, 'badge' => null, 'badgeColor' => 'text-tertiary bg-tertiary/10'])

<div class="bg-surface-container-low border border-outline-variant/30 rounded-xl p-6 hover:border-outline-variant/80 transition-colors">
    <div class="flex justify-between items-start mb-4">
        <div class="w-10 h-10 rounded-full {{ $iconBg }} flex items-center justify-center {{ $iconColor }}">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">{{ $icon }}</span>
        </div>
        @if($badge)
            <span class="text-label-caps font-semibold {{ $badgeColor }} px-2 py-1 rounded-full flex items-center gap-1">
                {{ $badge }}
            </span>
        @endif
    </div>
    <h3 class="text-on-surface-variant font-medium mb-1 text-sm">{{ $label }}</h3>
    <div class="flex items-baseline gap-2">
        <span class="text-3xl font-bold text-on-surface">{{ $value }}</span>
        @if($suffix)
            <span class="text-on-surface-variant text-sm">{{ $suffix }}</span>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
