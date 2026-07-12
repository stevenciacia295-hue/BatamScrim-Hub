<x-app-layout>
    <x-slot name="header">
        <div class="text-center sm:text-left">
            <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">DASHBOARD</h1>
            <p class="text-slate-400 text-sm mt-1">Welcome back, <span class="text-amber-400 font-semibold">{{ Auth::user()->name }}</span></p>
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10" data-aos="fade-up">
                @php
                    $totalScrims = \App\Models\Scrim::count();
                    $openScrims = \App\Models\Scrim::where('status', 'open')->count();
                    $totalTeams = \App\Models\Team::count();
                    $totalGames = \App\Models\Game::count();
                @endphp

                <div class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl p-5 text-center hover:border-amber-400/40 transition-all duration-300 hover:-translate-y-0.5">
                    <div class="text-3xl font-gaming font-bold text-amber-400">{{ $totalScrims }}</div>
                    <p class="text-xs font-gaming uppercase tracking-wider text-slate-400 mt-1">Total Scrims</p>
                </div>
                <div class="bg-slate-900/60 backdrop-blur-sm border border-green-500/20 rounded-xl p-5 text-center hover:border-green-400/40 transition-all duration-300 hover:-translate-y-0.5">
                    <div class="text-3xl font-gaming font-bold text-green-400">{{ $openScrims }}</div>
                    <p class="text-xs font-gaming uppercase tracking-wider text-slate-400 mt-1">Open Scrims</p>
                </div>
                <div class="bg-slate-900/60 backdrop-blur-sm border border-cyan-500/20 rounded-xl p-5 text-center hover:border-cyan-400/40 transition-all duration-300 hover:-translate-y-0.5">
                    <div class="text-3xl font-gaming font-bold text-cyan-400">{{ $totalTeams }}</div>
                    <p class="text-xs font-gaming uppercase tracking-wider text-slate-400 mt-1">Teams</p>
                </div>
                <div class="bg-slate-900/60 backdrop-blur-sm border border-purple-500/20 rounded-xl p-5 text-center hover:border-purple-400/40 transition-all duration-300 hover:-translate-y-0.5">
                    <div class="text-3xl font-gaming font-bold text-purple-400">{{ $totalGames }}</div>
                    <p class="text-xs font-gaming uppercase tracking-wider text-slate-400 mt-1">Games</p>
                </div>
            </div>

            {{-- Hero welcome card --}}
            <div data-aos="fade-up" data-aos-delay="100" class="relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden mb-8">
                <div class="h-[3px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                <div class="p-8 md:p-12 text-center">
                    <div class="text-5xl mb-4">🎮</div>
                    <h2 class="font-gaming text-2xl md:text-3xl font-bold text-white tracking-wider mb-3">
                        WELCOME TO <span class="bg-gradient-to-r from-amber-400 to-yellow-500 bg-clip-text text-transparent">BATAMSCRIM-HUB</span>
                    </h2>
                    <p class="text-slate-400 text-sm md:text-base max-w-2xl mx-auto mb-8">
                        The ultimate esports scrim & tournament management platform. Create, join, and manage your scrim matches like a pro.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('scrims.index') }}" class="px-8 py-3 rounded-lg font-gaming text-sm font-bold uppercase tracking-[0.15em] bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_25px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_35px_-3px_rgba(251,191,36,0.7)] transition-all duration-300">
                            EXPLORE SCRIMS
                        </a>
                        @if(Auth::user()?->role === 'admin')
                            <a href="{{ route('scrims.create') }}" class="px-8 py-3 rounded-lg font-gaming text-sm font-bold uppercase tracking-[0.15em] border border-amber-500/40 text-amber-400 hover:bg-amber-500/10 transition-all duration-300">
                                CREATE SCRIM
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Recent Scrims --}}
            @php $recent = \App\Models\Scrim::with('game')->withCount('registrations')->latest()->take(3)->get(); @endphp
            @if($recent->isNotEmpty())
                <div data-aos="fade-up" data-aos-delay="150">
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-4">RECENT SCRIMS</h3>
                    <div class="grid gap-4 md:grid-cols-3">
                        @foreach($recent as $scrim)
                            <a href="{{ route('scrims.show', $scrim) }}"
                               class="group bg-slate-900/40 backdrop-blur-sm border border-slate-700/30 rounded-xl p-5 hover:border-amber-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="px-2 py-0.5 text-[10px] font-gaming font-bold uppercase tracking-wider rounded-full border border-slate-600/50 text-slate-400">
                                        {{ $scrim->game?->name }}
                                    </span>
                                    <span class="text-xs text-slate-500">{{ $scrim->registrations_count }}/{{ $scrim->max_teams }}</span>
                                </div>
                                <p class="font-gaming text-sm font-bold text-white group-hover:text-amber-400 transition-colors">{{ $scrim->title }}</p>
                                <p class="text-xs text-slate-500 mt-2">{{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
