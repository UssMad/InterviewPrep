<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2.5 bg-transparent border border-outline-variant rounded-lg font-bold text-sm text-on-surface-variant uppercase tracking-widest hover:text-on-surface hover:border-outline focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
