<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center gap-2 px-5 py-2.5 bg-primary border border-transparent rounded-lg font-bold text-sm text-on-primary uppercase tracking-widest hover:bg-primary-fixed-dim focus:bg-primary-fixed-dim active:bg-primary-fixed-dim focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
