<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.manage-games') }}" class="text-slate-400 hover:text-white transition text-sm">← Back to Games</a>
            <h2 class="text-xl font-bold text-white">Trash</h2>
        </div>
    </x-slot>

    <div class="bg-surface border border-slate-800 rounded-xl overflow-hidden overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900/60 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Cover</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Developer</th>
                    <th class="px-6 py-3">Deleted</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse ($games as $game)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4">
                            <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="w-10 h-14 rounded object-cover ring-1 ring-slate-700">
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-300">{{ $game->title }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $game->category->name }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $game->developer }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $game->deleted_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <form action="{{ route('admin.manage-games.restore', $game) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-emerald-400 hover:text-emerald-300 text-xs font-semibold">Restore</button>
                                </form>

                                <form action="{{ route('admin.manage-games.force-delete', $game) }}" method="POST"
                                      onsubmit="return confirm('Permanently delete &quot;{{ addslashes($game->title) }}&quot; and its image? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Delete Forever</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">The trash is empty.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $games->links('vendor.pagination.respawn') }}
    </div>
</x-app-layout>