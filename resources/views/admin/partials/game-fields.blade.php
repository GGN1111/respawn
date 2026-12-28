@php
    $input = 'w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition';
    $label = 'block text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2';
@endphp

<div>
    <label for="title" class="{{ $label }}">Game Title</label>
    <input type="text" name="title" id="title" value="{{ old('title', $game?->title) }}" placeholder="e.g. Elden Ring" class="{{ $input }}">
    @error('title') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="developer" class="{{ $label }}">Developer</label>
        <input type="text" name="developer" id="developer" value="{{ old('developer', $game?->developer) }}" placeholder="e.g. FromSoftware" class="{{ $input }}">
        @error('developer') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="year" class="{{ $label }}">Release Year</label>
        <input type="number" name="year" id="year" value="{{ old('year', $game?->year) }}" min="1970" max="{{ date('Y') + 1 }}" class="{{ $input }}">
        @error('year') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="category_id" class="{{ $label }}">Category</label>
        <select name="category_id" id="category_id" class="{{ $input }}">
            <option value="">Select a category…</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $game?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="{{ $label }}">Status</label>
        <select name="status" id="status" class="{{ $input }}">
            @foreach (['Draft', 'Pending Review', 'Published'] as $status)
                <option value="{{ $status }}" @selected(old('status', $game?->status ?? 'Draft') == $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
    </div>
</div>
<div>
    <label for="cover_image" class="{{ $label }}">Cover Image</label>

    @if ($game?->cover_image)
        <img src="{{ $game->cover_url }}" alt="Current cover" class="w-28 rounded-lg mb-3 ring-1 ring-slate-700">
    @endif

    <input type="file" name="cover_image" id="cover_image" accept="image/png,image/jpeg,image/webp"
        class="block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-emerald-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-950 hover:file:bg-emerald-400">
    <p class="text-xs text-slate-500 mt-1.5">JPG, PNG or WebP, max 4 MB. It is resized, watermarked and converted to WebP on upload.</p>
    @error('cover_image') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
</div>

<div>
    <label for="description" class="{{ $label }}">Description</label>
    <textarea name="description" id="description" rows="4" placeholder="Short synopsis…" class="{{ $input }} resize-none">{{ old('description', $game?->description) }}</textarea>
    @error('description') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
</div>