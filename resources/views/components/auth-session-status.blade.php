@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-primary bg-primary/10 border border-primary/20 px-4 py-3 rounded-xl']) }}>
        {{ $status }}
    </div>
@endif
