<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-[#0a0e1a]/70 backdrop-blur-md border-b border-amber-500/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-gaming text-lg sm:text-xl font-bold bg-gradient-to-r from-amber-400 to-yellow-500 bg-clip-text text-transparent tracking-[0.15em] flex items-center gap-2">
                    ⚡ BATAMSCRIM-HUB
                </a>

                <div class="hidden sm:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 text-sm font-semibold tracking-wider uppercase text-gray-300 hover:text-amber-400 border-b-2 border-transparent hover:border-amber-400 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-amber-400 border-amber-400' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('scrims.index') }}"
                       class="px-3 py-2 text-sm font-semibold tracking-wider uppercase text-gray-300 hover:text-amber-400 border-b-2 border-transparent hover:border-amber-400 transition-all duration-200 {{ request()->routeIs('scrims.*') ? 'text-amber-400 border-amber-400' : '' }}">
                        Scrims
                    </a>
                    @if(Auth::user()?->role === 'admin')
                        <a href="{{ route('games.index') }}"
                           class="px-3 py-2 text-sm font-semibold tracking-wider uppercase text-gray-300 hover:text-amber-400 border-b-2 border-transparent hover:border-amber-400 transition-all duration-200 {{ request()->routeIs('games.*') ? 'text-amber-400 border-amber-400' : '' }}">
                            Games
                        </a>
                        <a href="{{ route('reports.index') }}"
                           class="px-3 py-2 text-sm font-semibold tracking-wider uppercase text-gray-300 hover:text-amber-400 border-b-2 border-transparent hover:border-amber-400 transition-all duration-200 {{ request()->routeIs('reports.*') ? 'text-amber-400 border-amber-400' : '' }}">
                            Reports
                        </a>
                    @endif
                </div>
            </div>

            @auth
                <div class="hidden sm:flex items-center gap-4">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-800/50 border border-amber-500/20 text-sm font-semibold text-gray-200 hover:border-amber-400/40 hover:text-amber-300 transition-all duration-200">
                            <span class="w-6 h-6 rounded-full bg-gradient-to-br from-amber-400 to-yellow-600 flex items-center justify-center text-xs font-bold text-black">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            {{ Auth::user()->name }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-56 rounded-xl bg-slate-900/95 backdrop-blur-md border border-amber-500/20 shadow-2xl py-2 overflow-hidden">
                            <div class="px-4 py-2 border-b border-slate-700/50">
                                <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-amber-500/10 hover:text-amber-400 transition">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-red-500/10 hover:text-red-400 transition">Log Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            <div class="flex sm:hidden items-center">
                <button @click="open = !open" class="p-2 text-gray-400 hover:text-amber-400 transition">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-amber-500/10">
        <div class="px-4 py-3 space-y-1 bg-slate-900/90 backdrop-blur-md">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-300 hover:bg-amber-500/10 hover:text-amber-400 {{ request()->routeIs('dashboard') ? 'text-amber-400 bg-amber-500/10' : '' }}">Dashboard</a>
            <a href="{{ route('scrims.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-300 hover:bg-amber-500/10 hover:text-amber-400 {{ request()->routeIs('scrims.*') ? 'text-amber-400 bg-amber-500/10' : '' }}">Scrims</a>
            @if(Auth::user()?->role === 'admin')
                <a href="{{ route('games.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-300 hover:bg-amber-500/10 hover:text-amber-400 {{ request()->routeIs('games.*') ? 'text-amber-400 bg-amber-500/10' : '' }}">Games</a>
                <a href="{{ route('reports.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-300 hover:bg-amber-500/10 hover:text-amber-400 {{ request()->routeIs('reports.*') ? 'text-amber-400 bg-amber-500/10' : '' }}">Reports</a>
            @endif
            @auth
                <hr class="border-slate-700/50 my-2">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-400 hover:text-amber-400">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-gray-400 hover:text-red-400">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
