{{-- Main Application Layout --}}
@props(['navActive' => ''])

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
            .material-symbols-outlined {
                font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-background text-on-surface text-body-base h-screen flex overflow-hidden">

        {{-- Sidebar (Desktop) --}}
        <x-sidebar :active="$navActive" />

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            {{-- Top Bar --}}
            <x-top-bar />

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="px-gutter pt-4">
                    <x-alert-banner type="success">{{ session('success') }}</x-alert-banner>
                </div>
            @endif

            @if (session('error'))
                <div class="px-gutter pt-4">
                    <x-alert-banner type="error">{{ session('error') }}</x-alert-banner>
                </div>
            @endif

            {{-- Scrollable Content --}}
            <main class="flex-1 overflow-y-auto p-margin-mobile md:p-gutter dark-scrollbar pb-20 md:pb-gutter">
                <div class="max-w-container-max mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>

        {{-- Mobile Bottom Nav --}}
        <x-mobile-bottom-nav :active="$navActive" />

    </body>
</html>
