<x-layout title="Respawn — Log a Game">

    <main class="max-w-2xl mx-auto px-6 py-12">
        <form action="{{ route('log.store') }}" method="POST" class="bg-surface border border-slate-800 rounded-2xl p-6 md:p-8 shadow-2xl">
            @csrf
        
            <h1 class="text-2xl font-extrabold text-white mb-1">Log a Game</h1>
            <p class="text-sm text-slate-500 mb-6">Track what you played and how you felt about it.</p>

            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Game</label>
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="game_title" placeholder="Search for a game..."
                        class="w-full bg-slate-900 border border-slate-700 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition">
                </div>
                <div class="mt-3 flex items-center gap-3 bg-slate-900/60 border border-slate-800 rounded-lg p-2.5">
                    <img src="https://picsum.photos/seed/eldenringposter/100/150" class="w-9 h-12 rounded object-cover" alt="selected game">
                    <div class="flex-1 text-sm">
                        <p class="font-semibold text-white">Elden Ring</p>
                        <p class="text-xs text-slate-500">FromSoftware · 2022</p>
                    </div>
                    <button type="button" class="text-slate-500 hover:text-white text-sm">✕</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Date Played</label>
                    <input type="date" name="date_played" value="{{ date('Y-m-d') }}"
                        class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition [color-scheme:dark]">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Status</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach (['Completed' => true, 'Playing' => false, 'Abandoned' => false, 'Backlog' => false] as $status => $isActive)
                        <button type="button"
                            onclick="document.querySelectorAll('.status-btn').forEach(b=>b.classList.remove('active')); this.classList.add('active'); document.getElementById('status_input').value='{{ $status }}';"
                            class="status-btn text-xs font-semibold px-3 py-2 rounded-lg border border-slate-700 text-slate-300 hover:border-emerald-500/50 transition {{ $isActive ? 'active' : '' }}">
                            {{ $status }}
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" id="status_input" name="status" value="Completed">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Your Rating</label>
                <div class="flex items-center gap-1 text-3xl text-slate-600" id="star-rating">
                    @for ($i = 1; $i <= 5; $i++)
                    <button type="button" data-value="{{ $i }}" onclick="setRating({{ $i }})" class="star-btn focus:outline-none">★</button>
                    @endfor
                    <input type="hidden" name="rating" id="rating_input" value="0">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Review</label>
                <textarea name="review" rows="4" placeholder="What did you think?"
                    class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition resize-none"></textarea>
            </div>

            <div class="mb-7">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Tags</label>
                <input type="text" name="tags" placeholder="e.g. souls-like, replay, coop (comma separated)"
                    class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition">
            </div>

            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm py-3.5 rounded-full transition">
                Save Entry
            </button>
        </form>
    </main>

    <script>
        function setRating(value) {
            document.getElementById('rating_input').value = value;
            document.querySelectorAll('#star-rating .star-btn').forEach(btn => {
                btn.classList.toggle('active', parseInt(btn.dataset.value) <= value);
            });
        }
    </script>
</x-layout>