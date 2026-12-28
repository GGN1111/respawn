<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Respawn' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .poster-card:hover .poster-overlay { opacity: 1; }
        .pill.active { background-color: #10b981; color: #052e21; border-color: #10b981; }
        .star-btn.active { color: #fbbf24; }
        .status-btn.active { background-color: #10b981; color: #052e21; border-color: #10b981; }
        ::-webkit-scrollbar { height: 6px; width: 6px; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>
<body class="font-sans text-slate-200 antialiased">

    {{-- SHARED NAVIGATION --}}
<nav class="sticky top-0 z-50 bg-base/90 backdrop-blur border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">

        {{-- LOGO + LINKS --}}
        <div class="flex items-center gap-10">
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white">
                Re<span class="text-emerald-500">spawn</span>
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-400">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-white' : 'hover:text-white transition' }}">
                    Home
                </a>
                <a href="{{ route('browse') }}"
                   class="{{ request()->routeIs('browse') ? 'text-white' : 'hover:text-white transition' }}">
                    Browse
                </a>
                <a href="{{ route('profile') }}"
                   class="{{ request()->routeIs('profile') ? 'text-white' : 'hover:text-white transition' }}">
                    Profile
                </a>
            </div>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="flex items-center gap-4 sm:gap-5">

            {{-- Guests: Letterboxd-style text links --}}
            @guest
                <a href="{{ route('login') }}"
                   class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-white transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}"
                   class="hidden sm:inline text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-white transition">
                    Create Account
                </a>
            @endguest

            {{-- Logged-in users: avatar dropdown --}}
            @auth
                <div class="relative group">
                    <button type="button" class="flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-white transition py-2">
                        <img src="https://i.pravatar.cc/40?img=12" class="w-8 h-8 rounded-full ring-2 ring-slate-700" alt="avatar">
                        <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- pt-2 bridges the gap so the menu doesn't close while moving the mouse --}}
                    <div class="absolute right-0 top-full w-48 pt-2 hidden group-hover:block group-focus-within:block">
                        <div class="bg-surface border border-slate-800 rounded-lg shadow-xl py-1">
                            @if (Auth::user()->role === 'admin')
                                <a href="{{ route('admin.manage-games') }}"
                                   class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                    Admin Dashboard
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                Account Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            <a href="{{ route('log') }}"
               class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm px-4 py-2 rounded-full transition">
                + Log Game
            </a>
        </div>
    </div>
</nav>

    {{-- PAGE CONTENT INJECTED HERE --}}
    @if (session('success') || session('error') || $errors->any())
    <div class="max-w-7xl mx-auto px-6 pt-6">
        <x-flash-messages />
    </div>
@endif

{{ $slot }}

    <footer class="border-t border-slate-800 py-8 text-center text-slate-600 text-sm">
        &copy; {{ date('Y') }} Respawn. Track the games you play.
    </footer>
</body>
</html>