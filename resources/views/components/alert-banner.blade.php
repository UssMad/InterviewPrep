{{-- Alert Banner Component --}}
@props(['type' => 'success'])

@php
    $classes = match($type) {
        'success' => 'bg-primary/10 border-primary/30 text-primary',
        'error'   => 'bg-error/10 border-error/30 text-error',
        'warning' => 'bg-tertiary/10 border-tertiary/30 text-tertiary',
        default   => 'bg-primary/10 border-primary/30 text-primary',
    };
    $icon = match($type) {
        'success' => 'check_circle',
        'error'   => 'error',
        'warning' => 'warning',
        default   => 'info',
    };
@endphp

<div {{ $attributes->merge(['class' => "flex items-center gap-3 px-4 py-3 rounded-xl border $classes"]) }}>
    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">{{ $icon }}</span>
    <span class="text-sm font-medium">{{ $slot }}</span>
</div>
