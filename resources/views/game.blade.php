<x-layout :title="'Respawn — ' . $gameTitle">

    {{-- BACKDROP --}}
    <section class="relative h-[420px] w-full overflow-hidden">
        <img src="https://picsum.photos/seed/{{ $slug }}/1600/700" class="absolute inset-0 w-full h-full object-cover opacity-40" alt="backdrop">
        <div class="absolute inset-0 bg-gradient-to-t from-base via-base/60 to-transparent"></div>
    </section>

    <main class="max-w-7xl mx-auto px-6 -mt-40 relative pb-16">

        <div class="flex flex-col md:flex-row gap-8">

            {{-- POSTER + ACTIONS --}}
            <div class="flex-shrink-0 md:w-64">
                {{-- NEW (1/4): real cover if the game exists, otherwise the old placeholder --}}
                <img src="{{ $game?->cover_url ?? 'https://picsum.photos/seed/' . $slug . '-poster/400/600' }}" class="w-40 md:w-64 rounded-xl shadow-2xl ring-1 ring-white/10 mx-auto md:mx-0" alt="{{ $gameTitle }} poster">

                <div class="mt-6 space-y-2.5">
                    <a href="{{ route('log') }}" class="block text-center bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm py-2.5 rounded-full transition">
                        ★ Log / Rate
                    </a>
                    <button class="w-full flex items-center justify-center gap-2 bg-surface hover:bg-slate-800 border border-slate-700 text-slate-200 font-medium text-sm py-2.5 rounded-full transition">
                        + Add to Wishlist
                    </button>
                    <button class="w-full flex items-center justify-center gap-2 bg-surface hover:bg-slate-800 border border-slate-700 text-slate-200 font-medium text-sm py-2.5 rounded-full transition">
                        ✓ Mark as Played
                    </button>
                </div>
            </div>

            {{-- DETAILS --}}
            <div class="flex-1 pt-4 md:pt-40">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">PC</span>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">PS5</span>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Xbox Series X</span>
                </div>

                {{-- NEW (2/4): real release year --}}
                <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $gameTitle }} <span class="text-slate-500 font-medium">({{ $game?->year ?? 2022 }})</span></h1>

                {{-- NEW (3/4): real developer --}}
                <p class="text-slate-400 mt-1 text-sm">Developed by {{ $game?->developer ?? 'FromSoftware' }}</p>

                {{-- RATING SUMMARY --}}
                <div class="mt-6 flex flex-col sm:flex-row gap-8 bg-surface border border-slate-800 rounded-xl p-5">
                    <div class="text-center flex-shrink-0">
                        <p class="text-4xl font-extrabold text-white">4.3</p>
                        <div class="text-amber-400 text-sm mt-1">★★★★☆</div>
                        <p class="text-xs text-slate-500 mt-1">28,412 ratings</p>
                    </div>
                    <div class="flex-1 space-y-1.5 w-full">
                        @php $bars = [5 => 62, 4 => 24, 3 => 9, 2 => 3, 1 => 2]; @endphp
                        @foreach ($bars as $star => $pct)
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-3 text-slate-400">{{ $star }}</span>
                            <div class="flex-1 h-2 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-8 text-slate-500 text-right">{{ $pct }}%</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- SYNOPSIS --}}
                <div class="mt-8">
                    <h2 class="text-lg font-bold text-white mb-2">Synopsis</h2>
                    {{-- NEW (4/4): real description, falling back to the old static text --}}
                    <p class="text-slate-400 text-sm leading-relaxed">
                        {{ $game?->description ?? 'Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring and become an Elden Lord in the Lands Between. A vast, open-world action RPG blending challenging combat with unprecedented freedom of exploration across a sprawling, decaying fantasy realm.' }}
                    </p>
                </div>

                {{-- RECENT REVIEWS --}}
                <div class="mt-10">
                    <h2 class="text-lg font-bold text-white mb-4">Recent Player Reviews</h2>
                    <div class="space-y-4">
                        @php
                            $reviews = [
                                ['user' => 'nightowl_dev', 'avatar' => 3, 'rating' => 5, 'text' => 'A masterclass in environmental storytelling. Every corner of the world feels intentional.'],
                                ['user' => 'graycat99', 'avatar' => 8, 'rating' => 4, 'text' => 'Brutal but fair. The final boss nearly broke me, but the payoff was unmatched.'],
                                ['user' => 'ashen.wanderer', 'avatar' => 31, 'rating' => 5, 'text' => 'The scale of this world still amazes me a hundred hours in.'],
                            ];
                        @endphp
                        @foreach ($reviews as $review)
                        <div class="flex gap-3 bg-surface border border-slate-800 rounded-xl p-4">
                            <img src="https://i.pravatar.cc/40?img={{ $review['avatar'] }}" class="w-9 h-9 rounded-full flex-shrink-0" alt="{{ $review['user'] }}">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-white">{{ $review['user'] }}</span>
                                    <span class="text-amber-400 text-xs">{{ str_repeat('★', $review['rating']) }}{{ str_repeat('☆', 5 - $review['rating']) }}</span>
                                </div>
                                <p class="text-sm text-slate-400 mt-1">{{ $review['text'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>