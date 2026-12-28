<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-white">Manage Users</h2>
    </x-slot>

    <div class="bg-surface border border-slate-800 rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900/60 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Username</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Role</th>
                    <th class="px-6 py-3">Joined</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @foreach ($users as $user)
                <tr class="hover:bg-slate-800/40 transition">
                    <td class="px-6 py-4 font-semibold text-white">{{ $user['username'] }}</td>
                    <td class="px-6 py-4 text-slate-400">{{ $user['email'] }}</td>
                    <td class="px-6 py-4">
                        @php
                            $badgeColor = match ($user['role']) {
                                'Admin'  => 'bg-indigo-500/15 text-indigo-400 border-indigo-500/30',
                                'Banned' => 'bg-red-500/15 text-red-400 border-red-500/30',
                                default  => 'bg-slate-500/15 text-slate-400 border-slate-500/30',
                            };
                        @endphp
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-md border {{ $badgeColor }}">
                            {{ $user['role'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-400">{{ $user['joined'] }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <button class="text-indigo-400 hover:text-indigo-300 text-xs font-semibold">Edit</button>
                        <button class="text-red-400 hover:text-red-300 text-xs font-semibold">Suspend</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>