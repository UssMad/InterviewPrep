{{-- Status Badge Component --}}
@props(['status'])

@php
    $config = match($status) {
        'to_review'   => ['label' => 'À revoir',  'bg' => 'bg-tertiary/10', 'border' => 'border-tertiary/20', 'text' => 'text-tertiary', 'dot' => 'bg-tertiary'],
        'in_progress' => ['label' => 'En cours',   'bg' => 'bg-secondary-container', 'border' => 'border-secondary/30', 'text' => 'text-on-secondary-container', 'dot' => 'bg-secondary'],
        'mastered'    => ['label' => 'Maîtrisé',   'bg' => 'bg-primary/10', 'border' => 'border-primary/20', 'text' => 'text-primary', 'dot' => 'bg-primary'],
        default       => ['label' => 'Inconnu',    'bg' => 'bg-surface-variant', 'border' => 'border-outline-variant', 'text' => 'text-on-surface-variant', 'dot' => 'bg-outline'],
    };
@endphp

<div class="flex items-center gap-1.5 {{ $config['bg'] }} border {{ $config['border'] }} {{ $config['text'] }} px-2 py-1 rounded">
    <div class="w-2 h-2 rounded-full {{ $config['dot'] }}"></div>
    <span class="text-label-caps font-semibold tracking-wider uppercase">{{ $config['label'] }}</span>
</div>
