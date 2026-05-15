{{-- Empty State Component --}}
@props(['icon' => 'search_off', 'title', 'message' => null, 'actionUrl' => null, 'actionLabel' => null])

<div class="flex flex-col items-center justify-center py-16 mt-stack-md border border-dashed border-outline-variant/30 rounded-xl bg-surface-container-lowest/50">
    <div class="w-16 h-16 rounded-full bg-surface-variant flex items-center justify-center mb-4">
        <span class="material-symbols-outlined text-on-surface-variant text-3xl">{{ $icon }}</span>
    </div>
    <h3 class="font-headline text-headline-md text-on-surface font-bold mb-2">{{ $title }}</h3>
    @if($message)
        <p class="text-on-surface-variant text-center max-w-md text-body-base">{{ $message }}</p>
    @endif
    @if($actionUrl)
        <a href="{{ $actionUrl }}" class="mt-6 bg-primary text-on-primary text-sm font-bold py-2.5 px-5 rounded-lg flex items-center gap-2 hover:bg-primary-fixed transition-colors">
            <span class="material-symbols-outlined text-[18px]">add</span>
            {{ $actionLabel }}
        </a>
    @endif
</div>
