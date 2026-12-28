<nav x-data="{ mobileOpen: false, userOpen: false }" class="sticky top-0 z-50 bg-base/90 backdrop-blur border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">

            {{-- LOGO + LINKS --}}
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white">
                    Re<span class="text-emerald-500">spawn</span>
                    <span class="text-[10px] font-semibold text-indigo-400 align-super ml-1">ADMIN</span>
                </a>

                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-400">
                    <a href="{{ route('admin.analytics') }}"
                       class="{{ request()->routeIs('admin.analytics') ? 'text-white' : 'hover:text-white transition' }}">
                        Analytics
                    </a>
                    <a href="{{ route('admin.manage-games') }}"
                       class="{{ request()->routeIs('admin.manage-games') ? 'text-white' : 'hover:text-white transition' }}">
                        Manage Games
                    </a>
                    <a href="{{ route('admin.manage-users') }}"
                       class="{{ request()->routeIs('admin.manage-users') ? 'text-white' : 'hover:text-white transition' }}">
                        Manage Users
                    </a>
                </div>
            </div>

            {{-- RIGHT SIDE --}}
            <div class="hidden md:flex items-center gap-5">
                <a href="{{ route('home') }}" class="text-xs font-medium text-slate-500 hover:text-white transition">
                    ← View Public Site
                </a>

                <div class="relative" @click.away="userOpen = false">
                    <button @click="userOpen = !userOpen" class="flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-white transition">
                        <img src="https://i.pravatar.cc/40?img=12" class="w-8 h-8 rounded-full ring-2 ring-slate-700" alt="avatar">
                        {{ Auth::user()->name ?? 'Admin' }}
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="userOpen" x-transition style="display: none;"
                         class="absolute right-0 mt-2 w-48 bg-surface border border-slate-800 rounded-lg shadow-xl py-1">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">
                            Account Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MOBILE TOGGLE --}}
            <div class="md:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen" class="text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileOpen" style="display:none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="mobileOpen" style="display: none;" class="md:hidden border-t border-slate-800 px-6 py-4 space-y-3">
        <a href="{{ route('admin.analytics') }}" class="block text-sm font-medium {{ request()->routeIs('admin.analytics') ? 'text-white' : 'text-slate-400' }}">Analytics</a>
        <a href="{{ route('admin.manage-games') }}" class="block text-sm font-medium {{ request()->routeIs('admin.manage-games') ? 'text-white' : 'text-slate-400' }}">Manage Games</a>
        <a href="{{ route('admin.manage-users') }}" class="block text-sm font-medium {{ request()->routeIs('admin.manage-users') ? 'text-white' : 'text-slate-400' }}">Manage Users</a>
        <a href="{{ route('home') }}" class="block text-sm font-medium text-slate-500">← View Public Site</a>
        <a href="{{ route('profile.edit') }}" class="block text-sm font-medium text-slate-400">Account Settings</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-slate-400">Log Out</button>
        </form>
    </div>
</nav>