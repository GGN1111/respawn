<x-layout title="Respawn — Browse">

    <main class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-2xl font-bold text-white mb-6">Browse the Library</h1>

        {{-- SEARCH --}}
        <div class="relative mb-6">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" placeholder="Search games, developers, tags..."
                class="w-full bg-surface border border-slate-800 rounded-xl pl-12 pr-4 py-3.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition">
        </div>

        {{-- FILTER PILLS --}}
        <div class="space-y-3 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500 mr-2">Genres</span>
                @foreach (['All' => true, 'RPG' => false, 'Action' => false, 'Indie' => false, 'Souls-like' => false, 'Strategy' => false] as $genre => $isActive)
                <button class="pill text-xs font-medium px-3.5 py-1.5 rounded-full border border-slate-700 text-slate-300 hover:border-emerald-500/50 hover:text-white transition {{ $isActive ? 'active' : '' }}">
                    {{ $genre }}
                </button>
                @endforeach
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500 mr-2">Platforms</span>
                @foreach (['PC' => true, 'PS5' => false, 'Switch' => false, 'Xbox' => false] as $platform => $isActive)
                <button class="pill text-xs font-medium px-3.5 py-1.5 rounded-full border border-slate-700 text-slate-300 hover:border-emerald-500/50 hover:text-white transition {{ $isActive ? 'active' : '' }}">
                    {{ $platform }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- RESULTS GRID --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            @php
                $games = [
                    ['title' => 'Elden Ring', 'slug' => 'elden-ring', 'seed' => 'eldenringposter', 'rating' => 4.6, 'year' => 2022],
                    ['title' => 'Hollow Knight: Silksong', 'slug' => 'hollow-knight-silksong', 'seed' => 'silksong', 'rating' => 4.8, 'year' => 2025],
                    ['title' => "Baldur's Gate 3", 'slug' => 'baldurs-gate-3', 'seed' => 'bg3', 'rating' => 4.9, 'year' => 2023],
                    ['title' => 'Hades II', 'slug' => 'hades-2', 'seed' => 'hades2', 'rating' => 4.5, 'year' => 2025],
                    ['title' => 'Cyberpunk 2077', 'slug' => 'cyberpunk-2077', 'seed' => 'cyberpunk', 'rating' => 4.2, 'year' => 2020],
                    ['title' => 'Death Stranding 2', 'slug' => 'death-stranding-2', 'seed' => 'deathstranding', 'rating' => 4.1, 'year' => 2025],
                    ['title' => 'Metaphor: ReFantazio', 'slug' => 'metaphor-refantazio', 'seed' => 'metaphor', 'rating' => 4.7, 'year' => 2024],
                    ['title' => 'Sekiro', 'slug' => 'sekiro', 'seed' => 'sekiro', 'rating' => 4.6, 'year' => 2019],
                    ['title' => 'Stardew Valley', 'slug' => 'stardew-valley', 'seed' => 'stardew', 'rating' => 4.4, 'year' => 2016],
                    ['title' => 'Persona 5 Royal', 'slug' => 'persona-5-royal', 'seed' => 'persona5', 'rating' => 4.7, 'year' => 2020],
                    ['title' => 'Disco Elysium', 'slug' => 'disco-elysium', 'seed' => 'discoelysium', 'rating' => 4.8, 'year' => 2019],
                    ['title' => 'God of War Ragnarök', 'slug' => 'god-of-war-ragnarok', 'seed' => 'gowragnarok', 'rating' => 4.5, 'year' => 2022],
                    ['title' => 'Monster Hunter Rise', 'slug' => 'monster-hunter-rise', 'seed' => 'monsterhunterrise', 'rating' => 4.3, 'year' => 2021],
                ];
            @endphp
            @foreach ($games as $game)
            <a href="{{ route('game.show', ['slug' => $game['slug']]) }}" class="poster-card group relative block rounded-lg overflow-hidden ring-1 ring-slate-800 hover:ring-emerald-500/50 transition">
                <img src="https://picsum.photos/seed/{{ $game['seed'] }}/300/450" class="w-full aspect-[2/3] object-cover group-hover:scale-105 transition duration-300" alt="{{ $game['title'] }}">
                <div class="poster-overlay absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent opacity-0 group-hover:opacity-100 flex flex-col justify-end p-3 transition-opacity duration-200">
                    <div class="flex items-center gap-1 text-amber-400 text-xs font-bold">★ <span class="text-white">{{ $game['rating'] }}</span></div>
                    <p class="text-white text-xs font-semibold mt-1 line-clamp-2">{{ $game['title'] }}</p>
                    <p class="text-slate-400 text-[11px]">{{ $game['year'] }}</p>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center">
            <button class="text-sm font-medium text-slate-400 hover:text-white border border-slate-800 hover:border-slate-700 px-6 py-2.5 rounded-full transition">
                Load More
            </button>
        </div>
    </main>
</x-layout>