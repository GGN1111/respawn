@if (session('success'))
    <div class="mb-6 flex items-start justify-between gap-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm rounded-lg px-4 py-3" role="alert">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400/70 hover:text-emerald-300" aria-label="Dismiss">✕</button>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start justify-between gap-4 bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-lg px-4 py-3" role="alert">
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-400/70 hover:text-red-300" aria-label="Dismiss">✕</button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-lg px-4 py-3" role="alert">
        <p class="font-semibold mb-1">Please fix the following:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif