@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-label-caps text-on-surface-variant uppercase tracking-wider mb-2']) }}>
    {{ $value ?? $slot }}
</label>
