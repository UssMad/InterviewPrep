{{-- Page Header Component --}}
@props(['title', 'subtitle' => null, 'actionUrl' => null, 'actionLabel' => null, 'actionIcon' => 'add', 'backUrl' => null, 'backLabel' => null])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-stack-md mb-stack-lg">
    <div>
        @if($backUrl)
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors mb-2">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                {{ $backLabel ?? 'Retour' }}
            </a>
        @endif
        <h2 class="font-display text-display-lg text-on-surface mb-1">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-on-surface-variant text-body-base">{{ $subtitle }}</p>
        @endif
    </div>
    @if($actionUrl)
        <a href="{{ $actionUrl }}"
           class="bg-primary text-on-primary rounded-lg py-2.5 px-5 flex items-center justify-center gap-2 font-bold hover:bg-primary-fixed transition-colors whitespace-nowrap self-start sm:self-auto text-sm focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background">
            <span class="material-symbols-outlined text-[18px]">{{ $actionIcon }}</span>
            {{ $actionLabel }}
        </a>
    @endif
</div>
