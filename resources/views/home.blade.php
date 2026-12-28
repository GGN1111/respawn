<x-layout title="Respawn — Home">

    {{-- HERO --}}
    <section class="relative h-[70vh] min-h-[480px] w-full overflow-hidden">
        <img src="https://picsum.photos/seed/eldenring/1600/900" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Trending game backdrop">
        <div class="absolute inset-0 bg-gradient-to-t from-base via-base/70 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-base/90 via-transparent to-transparent"></div>

        <div class="relative max-w-7xl mx-auto px-6 h-full flex items-end pb-16">
            <div class="flex gap-6 items-end">
                <img src="https://picsum.photos/seed/eldenringposter/300/450" class="w-40 md:w-56 rounded-lg shadow-2xl ring-1 ring-white/10 hidden sm:block" alt="poster">
                <div class="max-w-xl">
                    <span class="inline-block text-xs font-semibold uppercase tracking-widest text-emerald-400 mb-3">Trending This Week</span>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight">Shadow of the Erdtree</h1>
                    <p class="mt-4 text-slate-300 text-sm md:text-base max-w-lg">
                        An unforgiving open-world action RPG set in a decaying fantasy realm. Explore, die, and rise again.
                    </p>
                    <div class="mt-5 flex items-center gap-4">
                        <div class="flex items-center gap-1 text-amber-400">
                            ★★★★★
                            <span class="text-slate-300 text-sm ml-2 font-semibold">4.6</span>
                            <span class="text-slate-500 text-sm">(12.4k logs)</span>
                        </div>
                    </div>
                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('game.show', ['slug' => 'elden-ring']) }}" class="bg-white text-slate-950 font-semibold px-5 py-2.5 rounded-full text-sm hover:bg-slate-200 transition">View Game</a>
                        <a href="{{ route('log') }}" class="bg-white/10 text-white font-semibold px-5 py-2.5 rounded-full text-sm hover:bg-white/20 transition backdrop-blur">Log It</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-6 py-14 space-y-16">

        {{-- POPULAR THIS WEEK --}}
        <section>
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-bold text-white">Popular Games This Week</h2>
                <a href="{{ route('browse') }}" class="text-sm text-slate-400 hover:text-emerald-400 transition">See all →</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
                @php
                    $popular = [
                        ['title' => 'Hollow Knight: Silksong', 'slug' => 'hollow-knight-silksong', 'seed' => 'silksong', 'rating' => 4.8],
                        ['title' => "Baldur's Gate 3", 'slug' => 'baldurs-gate-3', 'seed' => 'bg3', 'rating' => 4.9],
                        ['title' => 'Hades II', 'slug' => 'hades-2', 'seed' => 'hades2', 'rating' => 4.5],
                        ['title' => 'Cyberpunk 2077', 'slug' => 'cyberpunk-2077', 'seed' => 'cyberpunk', 'rating' => 4.2],
                        ['title' => 'Death Stranding 2', 'slug' => 'death-stranding-2', 'seed' => 'deathstranding', 'rating' => 4.1],
                        ['title' => 'Metaphor: ReFantazio', 'slug' => 'metaphor-refantazio', 'seed' => 'metaphor', 'rating' => 4.7],
                    ];
                @endphp
                @foreach ($popular as $game)
                <a href="{{ route('game.show', ['slug' => $game['slug']]) }}" class="poster-card group relative block rounded-lg overflow-hidden ring-1 ring-slate-800 hover:ring-emerald-500/50 transition">
                    <img src="https://picsum.photos/seed/{{ $game['seed'] }}/300/450" class="w-full aspect-[2/3] object-cover group-hover:scale-105 transition duration-300" alt="{{ $game['title'] }}">
                    <div class="poster-overlay absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 flex items-end p-3 transition-opacity">
                        <div class="flex items-center gap-1 text-amber-400 text-xs font-semibold">
                            ★ <span class="text-white">{{ $game['rating'] }}</span>
                        </div>
                    </div>
                    <p class="mt-2 text-xs font-medium text-slate-300 line-clamp-2">{{ $game['title'] }}</p>
                </a>
                @endforeach
            </div>
        </section>

        {{-- RECENT REVIEWS --}}
        <section>
            <h2 class="text-xl font-bold text-white mb-5">Recent Reviews from the Community</h2>
            <div class="space-y-4">
                @php
                    $reviews = [
                        ['user' => 'nightowl_dev', 'avatar' => 3, 'game' => 'Elden Ring', 'slug' => 'elden-ring', 'seed' => 'eldenringposter', 'rating' => 5, 'text' => 'A masterclass in environmental storytelling. Every corner of the Lands Between feels intentional and alive.'],
                        ['user' => 'pixel.jade', 'avatar' => 47, 'game' => 'Hades II', 'slug' => 'hades-2', 'seed' => 'hades2', 'rating' => 4, 'text' => 'Roguelike combat has never felt this fluid. The art direction alone is worth the price of admission.'],
                        ['user' => 'ctrl_altdefeat', 'avatar' => 22, 'game' => 'Cyberpunk 2077', 'slug' => 'cyberpunk-2077', 'seed' => 'cyberpunk', 'rating' => 4, 'text' => 'Phantom Liberty fixed nearly everything I disliked at launch. Night City finally feels lived-in.'],
                    ];
                @endphp
                @foreach ($reviews as $review)
                <div class="flex gap-4 bg-surface border border-slate-800 rounded-xl p-4 hover:border-slate-700 transition">
                    <img src="https://picsum.photos/seed/{{ $review['seed'] }}/100/150" class="w-14 h-20 rounded-md object-cover flex-shrink-0" alt="{{ $review['game'] }}">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="https://i.pravatar.cc/40?img={{ $review['avatar'] }}" class="w-6 h-6 rounded-full" alt="{{ $review['user'] }}">
                            <span class="text-sm font-semibold text-white">{{ $review['user'] }}</span>
                            <span class="text-slate-500 text-sm">reviewed</span>
                            <a href="{{ route('game.show', ['slug' => $review['slug']]) }}" class="text-sm font-semibold text-emerald-400 hover:underline">{{ $review['game'] }}</a>
                        </div>
                        <div class="text-amber-400 text-xs mb-1.5">
                            {{ str_repeat('★', $review['rating']) }}{{ str_repeat('☆', 5 - $review['rating']) }}
                        </div>
                        <p class="text-sm text-slate-400 line-clamp-2">{{ $review['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </main>
</x-layout>