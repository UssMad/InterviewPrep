<x-guest-layout>
    <div class="mb-10">
        <h2 class="font-headline text-headline-md text-on-surface mb-2">Bon retour</h2>
        <p class="text-body-base text-on-surface-variant">Connectez-vous pour continuer votre préparation.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-stack-md">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">mail</span>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="vous@exemple.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">lock</span>
                <x-text-input id="password" class="block w-full pl-10" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-primary text-on-primary font-semibold text-label-caps uppercase py-3 rounded-lg hover:bg-primary-fixed transition-colors mt-stack-md flex items-center justify-center gap-2">
            Se connecter
            <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </button>
    </form>

    <div class="mt-12 text-center">
        <p class="text-body-base text-on-surface-variant">Pas encore de compte ?
            <a class="text-primary hover:text-primary-fixed transition-colors font-semibold" href="{{ route('register') }}">S'inscrire</a>
        </p>
    </div>
</x-guest-layout>
