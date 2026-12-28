<x-layout title="Respawn — Profile">

    {{-- HEADER --}}
<section class="border-b border-slate-800">
    <div class="h-40 md:h-56 w-full overflow-hidden relative">
        <img src="https://picsum.photos/seed/profilebanner/1600/400" class="w-full h-full object-cover opacity-40" alt="banner">
        <div class="absolute inset-0 bg-gradient-to-t from-base via-base/80 to-transparent"></div>
    </div>
    <div class="max-w-7xl mx-auto px-6 -mt-16 pb-8 flex flex-col sm:flex-row sm:items-end gap-5 relative z-10">
        <img src="https://i.pravatar.cc/160?img=12" class="w-28 h-28 rounded-full ring-4 ring-base object-cover" alt="avatar">
        <div class="flex-1">
            <h1 class="text-2xl font-extrabold text-white drop-shadow-md">kaelen_plays</h1>
            <p class="text-slate-300 text-sm mt-1 max-w-md drop-shadow-md">Backlog completionist. Currently obsessed with anything Soulslike. PC / PS5.</p>
        </div>
        <div class="flex gap-8 sm:gap-10 text-center">
            <div>
                <p class="text-xl font-bold text-white">312</p>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Played</p>
            </div>
            <div>
                <p class="text-xl font-bold text-white">1,840</p>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Hours</p>
            </div>
            <div>
                <p class="text-xl font-bold text-white">96</p>
                <p class="text-xs text-slate-500 uppercase tracking-wide">Reviews</p>
            </div>
        </div>
    </div>
</section>

    <main class="max-w-7xl mx-auto px-6 py-10 space-y-12">

        {{-- FAVORITE 4 --}}
        <section>
            <h2 class="text-lg font-bold text-white mb-4">Favorite Games</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @php
                    $favorites = [
                        ['title' => 'Elden Ring', 'slug' => 'elden-ring', 'seed' => 'eldenringposter'],
                        ['title' => 'Disco Elysium', 'slug' => 'disco-elysium', 'seed' => 'discoelysium'],
                        ['title' => 'Persona 5 Royal', 'slug' => 'persona-5-royal', 'seed' => 'persona5'],
                        ['title' => 'Sekiro', 'slug' => 'sekiro', 'seed' => 'sekiro'],
                    ];
                @endphp
                @foreach ($favorites as $game)
                <a href="{{ route('game.show', ['slug' => $game['slug']]) }}" class="group relative block rounded-lg overflow-hidden ring-1 ring-emerald-500/30 hover:ring-emerald-500 transition">
                    <img src="https://picsum.photos/seed/{{ $game['seed'] }}/300/450" class="w-full aspect-[2/3] object-cover group-hover:scale-105 transition duration-300" alt="{{ $game['title'] }}">
                </a>
                @endforeach
            </div>
        </section>

        {{-- DIARY --}}
        <section>
            <h2 class="text-lg font-bold text-white mb-4">Recent Diary</h2>
            <div class="divide-y divide-slate-800 bg-surface border border-slate-800 rounded-xl overflow-hidden">
                @php
                    $diary = [
                        ['date' => 'Aug 24', 'title' => 'Elden Ring', 'slug' => 'elden-ring', 'seed' => 'eldenringposter', 'rating' => 5, 'note' => 'Finally beat the final boss. Absolutely worth the 40 attempts.'],
                        ['date' => 'Aug 19', 'title' => 'Hades II', 'slug' => 'hades-2', 'seed' => 'hades2', 'rating' => 4, 'note' => 'Early access but already tighter than most finished roguelikes.'],
                        ['date' => 'Aug 12', 'title' => 'Cyberpunk 2077', 'slug' => 'cyberpunk-2077', 'seed' => 'cyberpunk', 'rating' => 4, 'note' => 'Replayed with Phantom Liberty. Night City feels alive now.'],
                        ['date' => 'Aug 03', 'title' => 'Stardew Valley', 'slug' => 'stardew-valley', 'seed' => 'stardew', 'rating' => 5, 'note' => 'Comfort game forever. Started a new farm on Ginger Island.'],
                    ];
                @endphp
                @foreach ($diary as $entry)
                <a href="{{ route('game.show', ['slug' => $entry['slug']]) }}" class="flex items-center gap-4 p-4 hover:bg-slate-800/40 transition">
                    <span class="text-xs font-semibold text-slate-500 w-14 flex-shrink-0">{{ $entry['date'] }}</span>
                    <img src="https://picsum.photos/seed/{{ $entry['seed'] }}/100/150" class="w-10 h-14 rounded object-cover flex-shrink-0" alt="{{ $entry['title'] }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white">{{ $entry['title'] }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $entry['note'] }}</p>
                    </div>
                    <span class="text-amber-400 text-xs flex-shrink-0">{{ str_repeat('★', $entry['rating']) }}{{ str_repeat('☆', 5 - $entry['rating']) }}</span>
                </a>
                @endforeach
            </div>
        </section>
    </main>
</x-layout>