<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 bg-error-container border border-transparent rounded-lg font-bold text-sm text-on-error-container uppercase tracking-widest hover:bg-error focus:outline-none focus:ring-2 focus:ring-error focus:ring-offset-2 focus:ring-offset-background transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
