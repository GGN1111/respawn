<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-white">Analytics Dashboard</h2>
    </x-slot>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-10">
        @php
            $cards = [
                ['label' => 'Total Users', 'value' => number_format($stats['total_users'])],
                ['label' => 'Total Games', 'value' => number_format($stats['total_games'])],
                ['label' => 'Total Reviews', 'value' => number_format($stats['total_reviews'])],
                ['label' => 'Logs This Week', 'value' => number_format($stats['total_logs_this_week'])],
                ['label' => 'Avg Site Rating', 'value' => $stats['avg_site_rating']],
                ['label' => 'Top Genre', 'value' => $stats['top_genre']],
            ];
        @endphp
        @foreach ($cards as $card)
        <div class="bg-surface border border-slate-800 rounded-xl p-4">
            <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold mb-1">{{ $card['label'] }}</p>
            <p class="text-2xl font-extrabold text-white">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- TOP GAMES --}}
    <div class="bg-surface border border-slate-800 rounded-xl p-6">
        <h3 class="text-lg font-bold text-white mb-4">Most Logged Games</h3>
        <div class="divide-y divide-slate-800">
            @foreach ($topGames as $game)
            <div class="flex items-center justify-between py-3">
                <span class="text-sm font-medium text-slate-200">{{ $game['title'] }}</span>
                <div class="flex items-center gap-6 text-sm">
                    <span class="text-slate-500">{{ $game['logs'] }} logs</span>
                    <span class="text-amber-400 font-semibold">★ {{ $game['rating'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>