<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'InterviewPrep') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">

        <!-- Material Symbols -->
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { background-color: #0B0C0E; }
        </style>
    </head>
    <body class="font-sans antialiased bg-background text-on-background min-h-screen flex items-center justify-center p-margin-mobile md:p-0">

        <div class="flex flex-col md:flex-row w-full max-w-container-max bg-surface-container-low rounded-xl md:min-h-[700px] overflow-hidden border border-outline-variant shadow-2xl relative z-10">

            {{-- Left Section - Illustration --}}
            <div class="hidden md:flex md:w-1/2 relative bg-surface-container-highest p-stack-lg flex-col justify-between overflow-hidden">
                {{-- Gradient Background --}}
                <div class="absolute inset-0 bg-gradient-to-br from-primary-container/20 to-secondary-container/10 z-0 pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-12">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">terminal</span>
                        <span class="font-headline text-headline-md text-on-surface">InterviewPrep</span>
                    </div>
                </div>

                <div class="relative z-10 flex-grow flex items-center justify-center">
                    <div class="w-full max-h-[400px] rounded-xl border border-outline-variant/30 bg-surface-container p-8 flex flex-col items-center justify-center text-center">
                        <span class="material-symbols-outlined text-primary text-6xl mb-4" style="font-variation-settings: 'FILL' 1;">psychology</span>
                        <p class="text-on-surface-variant text-lg">Votre plateforme de préparation technique</p>
                    </div>
                </div>

                <div class="relative z-10 mt-12 max-w-md">
                    <h1 class="font-display text-display-lg text-on-surface mb-stack-sm">Maîtrisez vos entretiens.</h1>
                    <p class="text-body-base text-on-surface-variant">La plateforme d'entraînement technique conçue pour les développeurs exigeants. Préparez-vous avec précision et confiance.</p>
                </div>
            </div>

            {{-- Right Section - Form --}}
            <div class="w-full md:w-1/2 p-stack-lg md:p-12 flex flex-col justify-center relative bg-surface">
                <div class="max-w-md w-full mx-auto">
                    {{-- Mobile Brand --}}
                    <div class="mb-10 md:hidden flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">terminal</span>
                        <span class="font-headline text-headline-md text-on-surface">InterviewPrep</span>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>

    </body>
</html>
