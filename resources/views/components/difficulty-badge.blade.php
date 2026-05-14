{{-- Difficulty Badge Component --}}
@props(['difficulty'])

@php
    $config = match($difficulty) {
        'junior' => ['label' => 'Junior', 'bg' => 'bg-surface-variant/50', 'border' => 'border-outline-variant/40', 'text' => 'text-on-surface-variant'],
        'mid'    => ['label' => 'Mid',    'bg' => 'bg-surface-variant',     'border' => 'border-outline-variant/40', 'text' => 'text-on-surface'],
        'senior' => ['label' => 'Senior', 'bg' => 'bg-error/10',           'border' => 'border-error/20',           'text' => 'text-error'],
        default  => ['label' => 'Inconnu','bg' => 'bg-surface-variant',     'border' => 'border-outline-variant',    'text' => 'text-on-surface-variant'],
    };
@endphp

<span class="font-mono text-code-sm {{ $config['bg'] }} border {{ $config['border'] }} {{ $config['text'] }} px-2 py-1 rounded">
    {{ $config['label'] }}
</span>
