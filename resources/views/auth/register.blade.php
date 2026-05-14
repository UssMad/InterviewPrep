<x-guest-layout>
    <div class="mb-10">
        <h2 class="font-headline text-headline-md text-on-surface mb-2">Créer un compte</h2>
        <p class="text-body-base text-on-surface-variant">Rejoignez InterviewPrep et commencez votre préparation.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-stack-md">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nom')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">person</span>
                <x-text-input id="name" class="block w-full pl-10" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Votre nom" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">mail</span>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="vous@exemple.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">lock</span>
                <x-text-input id="password" class="block w-full pl-10" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline-variant">lock</span>
                <x-text-input id="password_confirmation" class="block w-full pl-10" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-primary text-on-primary font-semibold text-label-caps uppercase py-3 rounded-lg hover:bg-primary-fixed transition-colors mt-stack-md flex items-center justify-center gap-2">
            S'inscrire
            <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </button>
    </form>

    <div class="mt-12 text-center">
        <p class="text-body-base text-on-surface-variant">Déjà inscrit ?
            <a class="text-primary hover:text-primary-fixed transition-colors font-semibold" href="{{ route('login') }}">Se connecter</a>
        </p>
    </div>
</x-guest-layout>
