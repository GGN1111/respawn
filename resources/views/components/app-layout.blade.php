<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Respawn') }} — Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        base: '#0f172a',
                        surface: '#161d30',
                        emerald: { 500: '#10b981' },
                        accent: '#6366f1',
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #0f172a; }
    </style>
</head>
<body class="font-sans text-slate-200 antialiased">
    <div class="min-h-screen bg-base">
        @include('layouts.navigation')

        {{-- Page Heading --}}
        @isset($header)
            <header class="bg-surface border-b border-slate-800">
                <div class="max-w-7xl mx-auto py-6 px-6">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Page Content --}}
        <main class="max-w-7xl mx-auto px-6 py-10">
        <x-flash-messages />
                {{ $slot }}
        </main>
    </div>
</body>
</html>