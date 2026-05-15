<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'InterviewPrep') }} - Maîtrisez vos entretiens techniques</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">

        <!-- Material Symbols -->
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-sans antialiased mesh-gradient min-h-screen flex flex-col">
        
        <!-- TopAppBar -->
        <header class="bg-surface/70 backdrop-blur-xl sticky top-0 z-50 border-b border-outline-variant flex justify-between items-center px-gutter py-stack-sm w-full h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-lg">
                    IP
                </div>
                <span class="font-headline text-headline-md font-bold text-on-surface">InterviewPrep</span>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-colors">Tableau de bord</a>
                    <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container text-xs font-bold border border-outline-variant">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-colors">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-primary text-on-primary text-sm font-bold py-2 px-5 rounded-lg hover:bg-primary-fixed transition-colors">S'inscrire</a>
                @endauth
            </div>
        </header>

        <main class="flex-grow grid-pattern">
            <!-- Hero Section -->
            <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-24 flex flex-col items-center text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 mb-stack-lg">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <span class="font-label-caps text-label-caps text-primary tracking-widest uppercase">Nouveau : IA Intégrée (Groq)</span>
                </div>
                
                <h1 class="font-display text-[48px] md:text-[72px] leading-[1.1] max-w-4xl mb-stack-md font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-primary via-primary-fixed to-secondary">
                    Maîtrisez vos entretiens techniques avec l'IA
                </h1>
                
                <p class="text-body-base text-on-surface-variant max-w-2xl mb-stack-lg text-lg">
                    Une plateforme d'entraînement sur mesure pour les développeurs. Générez des questions spécifiques à votre stack, suivez votre maîtrise et décrochez le poste de vos rêves.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-primary text-on-primary px-8 py-4 rounded-xl font-bold hover:bg-primary-fixed transition-all hover:scale-105 active:scale-95 duration-200 flex items-center gap-2 shadow-lg shadow-primary/20">
                            Reprendre l'entraînement
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="bg-primary text-on-primary px-8 py-4 rounded-xl font-bold hover:bg-primary-fixed transition-all hover:scale-105 active:scale-95 duration-200 flex items-center gap-2 shadow-lg shadow-primary/20">
                            Commencer l'entraînement
                            <span class="material-symbols-outlined">rocket_launch</span>
                        </a>
                        <a href="{{ route('login') }}" class="bg-transparent border border-outline text-on-surface px-8 py-4 rounded-xl font-medium hover:border-primary hover:text-primary transition-all duration-200">
                            Voir une démo
                        </a>
                    @endauth
                </div>
            </section>

            <!-- Visual Feature: Dashboard Mockup -->
            <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pb-24">
                <div class="glass-card rounded-2xl p-2 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-b from-primary/5 to-transparent pointer-events-none"></div>
                    <div class="bg-surface-container rounded-xl border border-outline-variant overflow-hidden shadow-2xl relative z-10 aspect-video">
                        <img alt="Interface de l'application" class="w-full h-full object-cover opacity-80 mix-blend-luminosity group-hover:opacity-100 transition-opacity duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7osDVtYqB_w7wixBhcrfYGNkubohw9mAYByL9PQD3Go-AyFwxgFLmJj71j5lUA6uIxaPRiT6zN3rQsy-gkGLyEwIPRM_hr3UX13AMfU6a-w4amS2bttlKWK5OtPepmd7n8r4jZeKcsgcUNu2JkQn3JhgWCHcZ-KfDuIO2kZHqcATPyJWHeB8icM0lyBXxOTv4QAIqSLFhVopFxdJK00STOsHs1fc409YCNkEE6J1J53FNj05CAJmQqZM5vShO7CZH-DbEP2XKk4nb"/>
                        
                        <!-- Overlay UI Elements for realism -->
                        <div class="absolute inset-0 flex flex-col p-6 pointer-events-none">
                            <div class="flex gap-4 mb-6">
                                <div class="w-48 h-8 bg-surface-variant/40 rounded-md animate-pulse"></div>
                                <div class="w-24 h-8 bg-surface-variant/40 rounded-md animate-pulse ml-auto"></div>
                            </div>
                            <div class="flex-grow grid grid-cols-3 gap-6">
                                <div class="col-span-2 space-y-4">
                                    <div class="w-full h-32 bg-surface-variant/40 rounded-lg animate-pulse"></div>
                                    <div class="w-full h-48 bg-surface-variant/40 rounded-lg animate-pulse"></div>
                                </div>
                                <div class="col-span-1 space-y-4">
                                    <div class="w-full h-24 bg-surface-variant/40 rounded-lg animate-pulse"></div>
                                    <div class="w-full h-24 bg-surface-variant/40 rounded-lg animate-pulse"></div>
                                    <div class="w-full h-24 bg-surface-variant/40 rounded-lg animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Bento Grid Features -->
            <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-24">
                <div class="text-center mb-16">
                    <h2 class="font-headline text-[32px] font-bold text-on-surface mb-4">Un arsenal complet pour votre préparation</h2>
                    <p class="text-on-surface-variant max-w-2xl mx-auto text-lg">Oubliez les listes génériques. Notre IA s'adapte à votre niveau et à la stack de l'entreprise visée.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[250px]">
                    <!-- Feature 1: Large -->
                    <div class="md:col-span-2 glass-card rounded-2xl p-8 flex flex-col justify-end relative overflow-hidden group hover:border-primary/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 p-8 text-primary/20 group-hover:text-primary/40 transition-colors">
                            <span class="material-symbols-outlined text-6xl" style="font-variation-settings: 'FILL' 1;">psychology</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-on-surface mb-2">Générez des questions sur mesure</h3>
                            <p class="text-on-surface-variant">Précisez la stack technique, le niveau de séniorité et l'entreprise cible. L'IA génère des scénarios ultra-réalistes.</p>
                        </div>
                    </div>
                    
                    <!-- Feature 2: Small -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-end relative overflow-hidden group hover:border-primary/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 p-8 text-secondary/20 group-hover:text-secondary/40 transition-colors">
                            <span class="material-symbols-outlined text-6xl" style="font-variation-settings: 'FILL' 1;">monitoring</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-on-surface mb-2">Suivi de maîtrise</h3>
                            <p class="text-on-surface-variant text-sm">Visualisez vos points forts et les lacunes à combler par domaine technique.</p>
                        </div>
                    </div>
                    
                    <!-- Feature 3: Small -->
                    <div class="glass-card rounded-2xl p-8 flex flex-col justify-end relative overflow-hidden group hover:border-primary/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 p-8 text-tertiary/20 group-hover:text-tertiary/40 transition-colors">
                            <span class="material-symbols-outlined text-6xl" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-on-surface mb-2">Archives intelligentes</h3>
                            <p class="text-on-surface-variant text-sm">Ne perdez jamais une note. Toutes vos sessions passées sont conservées en sécurité.</p>
                        </div>
                    </div>
                    
                    <!-- Feature 4: Large -->
                    <div class="md:col-span-2 glass-card rounded-2xl p-8 flex flex-col justify-end relative overflow-hidden group hover:border-primary/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 p-8 text-primary/20 group-hover:text-primary/40 transition-colors">
                            <span class="material-symbols-outlined text-6xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-on-surface mb-2">Optimisé par Llama 3</h3>
                            <p class="text-on-surface-variant">Profitez de la puissance du dernier modèle de Meta via Groq pour des questions précises et un feedback pertinent.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="mt-20 border-t border-outline-variant/20 py-12 text-center relative z-10">
            <p class="text-on-surface-variant text-sm">© {{ date('Y') }} InterviewPrep. Conçu pour les ingénieurs tech.</p>
        </footer>
    </body>
</html>
