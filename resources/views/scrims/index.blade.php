<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">SCRIMMAGES</h1>
                <p class="text-slate-400 text-sm mt-1">Browse and join available scrim tournaments</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 text-sm text-slate-400">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    {{ $scrims->where('status', 'open')->count() }} Open
                </div>
                @if(Auth::user()?->role === 'admin')
                    <a href="{{ route('scrims.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-gaming text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_20px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_30px_-3px_rgba(251,191,36,0.7)] transition-all duration-300">
                        + Create Scrim
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div data-aos="fade-down" class="mb-6 px-5 py-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-semibold backdrop-blur-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($scrims as $scrim)
                    <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}"
                         class="group relative bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden hover:border-amber-400/50 transition-all duration-500 hover:shadow-[0_0_30px_-5px_rgba(251,191,36,0.25)] hover:-translate-y-1">

                        <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>

                        <div class="p-5">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 text-xs font-gaming font-bold uppercase tracking-wider rounded-full border
                                    @switch($scrim->game?->name)
                                        @case('Mobile Legends') bg-yellow-500/15 text-yellow-400 border-yellow-500/30 @break
                                        @case('Valorant') bg-red-500/15 text-red-400 border-red-500/30 @break
                                        @case('PUBG Mobile') bg-green-500/15 text-green-400 border-green-500/30 @break
                                        @default bg-cyan-500/15 text-cyan-400 border-cyan-500/30 @endswitch">
                                    {{ $scrim->game?->name }}
                                </span>

                                <div class="flex items-center gap-1.5">
                                    <span class="relative flex h-2.5 w-2.5">
                                        @if($scrim->status === 'open')
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                                        @elseif($scrim->status === 'ongoing')
                                            <span class="animate-pulse absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-yellow-500"></span>
                                        @else
                                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-slate-500"></span>
                                        @endif
                                    </span>
                                    <span class="text-[10px] font-gaming font-bold uppercase tracking-wider
                                        @if($scrim->status === 'open') text-green-400
                                        @elseif($scrim->status === 'ongoing') text-yellow-400
                                        @else text-slate-500 @endif">
                                        {{ $scrim->status }}
                                    </span>
                                </div>
                            </div>

                            <h3 class="font-gaming text-lg font-bold text-white mb-3 tracking-wide">{{ $scrim->title }}</h3>

                            <div class="space-y-2 mb-4 text-sm text-slate-400">
                                <div class="flex items-center gap-2.5">
                                    <span class="text-amber-400/70">📅</span>
                                    <span>{{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="text-amber-400/70">⏰</span>
                                    <span>{{ \Carbon\Carbon::parse($scrim->schedule_time)->format('H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="text-amber-400/70">👥</span>
                                    <span>{{ $scrim->registrations_count }} / {{ $scrim->max_teams }} Teams</span>
                                </div>
                            </div>

                            <div class="w-full bg-slate-700/40 rounded-full h-2 mb-4 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-yellow-400 transition-all duration-700 ease-out"
                                     style="width: {{ min(($scrim->registrations_count / max($scrim->max_teams, 1)) * 100, 100) }}%">
                                </div>
                            </div>

                            <a href="{{ route('scrims.show', $scrim) }}"
                               class="block w-full text-center py-2.5 rounded-lg font-gaming text-xs font-bold uppercase tracking-[0.15em] bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_20px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_30px_-3px_rgba(251,191,36,0.7)] transition-all duration-300">
                                DAFTAR SCRIM
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16" data-aos="fade-up">
                        <p class="text-slate-500 text-lg font-semibold">No scrims available yet.</p>
                        @if(Auth::user()?->role === 'admin')
                            <a href="{{ route('scrims.create') }}" class="mt-4 inline-block text-amber-400 hover:text-amber-300 underline">Create the first scrim</a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
