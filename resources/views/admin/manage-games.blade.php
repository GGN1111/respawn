<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-bold text-white">Manage Games</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.manage-games.trash') }}"
                class="bg-surface hover:bg-slate-800 border border-slate-700 text-slate-300 font-medium text-sm px-4 py-2 rounded-full transition">
                 Trash @if ($trashedCount) ({{ $trashedCount }}) @endif
                </a>
                <a href="{{ route('admin.manage-games.create') }}"
                   class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm px-4 py-2 rounded-full transition">
                    + Add Game
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-surface border border-slate-800 rounded-xl overflow-hidden overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900/60 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Cover</th>   {{-- NEW: first column --}}
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Developer</th>
                    <th class="px-6 py-3">Year</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse ($games as $game)
                    <tr class="hover:bg-slate-800/40 transition">
                        {{-- NEW: first cell --}}
                        <td class="px-6 py-4">
                            <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="w-10 h-14 rounded object-cover ring-1 ring-slate-700">
                        </td>
                        <td class="px-6 py-4 font-semibold text-white">{{ $game->title }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $game->category->name }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $game->developer }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $game->year }}</td>
                        <td class="px-6 py-4">
                            @php
                                $badgeColor = match ($game->status) {
                                    'Published'      => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                    'Pending Review' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                    default          => 'bg-slate-500/15 text-slate-400 border-slate-500/30',
                                };
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-md border {{ $badgeColor }}">{{ $game->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.manage-games.edit', $game) }}" class="text-indigo-400 hover:text-indigo-300 text-xs font-semibold">Edit</a>

                                <form action="{{ route('admin.manage-games.destroy', $game) }}" method="POST"
                                      onsubmit="return confirm('Move &quot;{{ addslashes($game->title) }}&quot; to the trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">No games yet. Add your first one!</td>  {{-- was 6 --}}
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $games->links('vendor.pagination.respawn') }}
    </div>
</x-app-layout>