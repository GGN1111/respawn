<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.manage-games') }}" class="text-slate-400 hover:text-white transition text-sm">← Back</a>
            <h2 class="text-xl font-bold text-white">Edit Game</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.manage-games.update', $game) }}" method="POST" enctype="multipart/form-data"
              class="bg-surface border border-slate-800 rounded-xl p-6 space-y-5">
            @csrf
            @method('PUT')

            @include('admin.partials.game-fields', ['game' => $game])

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.manage-games') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium text-sm px-5 py-2.5 rounded-full transition">Cancel</a>
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm px-5 py-2.5 rounded-full transition">Update Game</button>
            </div>
        </form>
    </div>
</x-app-layout>