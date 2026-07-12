<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <span class="px-3 py-0.5 text-xs font-gaming font-bold uppercase tracking-wider rounded-full border
                        @switch($scrim->game?->name)
                            @case('Mobile Legends') bg-yellow-500/15 text-yellow-400 border-yellow-500/30 @break
                            @case('Valorant') bg-red-500/15 text-red-400 border-red-500/30 @break
                            @case('PUBG Mobile') bg-green-500/15 text-green-400 border-green-500/30 @break
                            @default bg-cyan-500/15 text-cyan-400 border-cyan-500/30 @endswitch">
                        {{ $scrim->game?->name }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="relative flex h-2 w-2">
                            @if($scrim->status === 'open')
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            @elseif($scrim->status === 'ongoing')
                                <span class="animate-pulse absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                            @else
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-slate-500"></span>
                            @endif
                        </span>
                        <span class="text-xs font-gaming font-bold uppercase tracking-wider
                            @if($scrim->status === 'open') text-green-400
                            @elseif($scrim->status === 'ongoing') text-yellow-400
                            @else text-slate-500 @endif">
                            {{ $scrim->status }}
                        </span>
                    </span>
                </div>
                <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">{{ $scrim->title }}</h1>
            </div>
            @if(Auth::user()?->role === 'admin')
                <div class="flex items-center gap-2">
                    <a href="{{ route('scrims.edit', $scrim) }}" class="px-4 py-2 rounded-lg text-xs font-gaming font-bold uppercase tracking-wider bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/30 transition-all">Edit</a>
                    <form action="{{ route('scrims.destroy', $scrim) }}" method="POST" class="inline" onsubmit="return confirm('Delete this scrim?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-lg text-xs font-gaming font-bold uppercase tracking-wider bg-red-600/20 text-red-400 border border-red-500/30 hover:bg-red-600/30 transition-all">Delete</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div data-aos="fade-down" class="mb-6 px-5 py-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-semibold backdrop-blur-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">

                    <div data-aos="fade-up" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                        <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                        <div class="p-6">
                            <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-6">SCRIM DETAILS</h3>
                            <dl class="grid grid-cols-2 gap-x-8 gap-y-5">
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Game</dt>
                                    <dd class="font-semibold text-white">{{ $scrim->game?->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Genre</dt>
                                    <dd class="font-semibold text-white">{{ $scrim->game?->genre }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Date</dt>
                                    <dd class="font-semibold text-white">{{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Time</dt>
                                    <dd class="font-semibold text-white">{{ \Carbon\Carbon::parse($scrim->schedule_time)->format('H:i') }} WIB</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Max Teams</dt>
                                    <dd class="font-semibold text-white">{{ $scrim->max_teams }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-gaming uppercase tracking-wider text-slate-500 mb-1">Registered</dt>
                                    <dd class="font-semibold text-white">{{ $scrim->registrations->count() }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="100" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                        <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                        <div class="p-6">
                            <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-6">
                                REGISTERED TEAMS
                                <span class="text-sm font-normal text-slate-400 tracking-normal">({{ $scrim->registrations->count() }}/{{ $scrim->max_teams }})</span>
                            </h3>

                            @if($scrim->registrations->isEmpty())
                                <p class="text-slate-500 text-center py-8">No teams registered yet. Be the first!</p>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left">
                                        <thead>
                                            <tr class="border-b border-slate-700/50 text-xs font-gaming uppercase tracking-wider text-slate-500">
                                                <th class="py-3 px-4">Team</th>
                                                <th class="py-3 px-4">Captain</th>
                                                <th class="py-3 px-4">Status</th>
                                                <th class="py-3 px-4">Score</th>
                                                @if(Auth::user()?->role === 'admin')
                                                    <th class="py-3 px-4">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($scrim->registrations as $reg)
                                                <tr class="border-b border-slate-800/50 hover:bg-slate-800/30 transition" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                                    <td class="py-3 px-4 font-bold text-white">{{ $reg->team?->team_name }}</td>
                                                    <td class="py-3 px-4 text-slate-400">{{ $reg->team?->user?->name ?? 'N/A' }}</td>
                                                    <td class="py-3 px-4">
                                                        <span class="px-2.5 py-1 text-[10px] font-gaming font-bold uppercase tracking-wider rounded-full border
                                                            @if($reg->status === 'approved') bg-green-500/15 text-green-400 border-green-500/30
                                                            @elseif($reg->status === 'pending') bg-yellow-500/15 text-yellow-400 border-yellow-500/30
                                                            @else bg-red-500/15 text-red-400 border-red-500/30 @endif">
                                                            {{ $reg->status }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 font-gaming text-sm font-bold {{ $reg->match_score ? 'text-amber-400' : 'text-slate-600' }}">
                                                        {{ $reg->match_score ?? '—' }}
                                                    </td>
                                                    @if(Auth::user()?->role === 'admin')
                                                        <td class="py-3 px-4">
                                                            <form action="{{ route('registrations.update', $reg) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-2 items-center">
                                                                @csrf @method('PUT')
                                                                <input type="text" name="match_score" placeholder="Score" value="{{ $reg->match_score }}"
                                                                       class="w-20 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white px-2 py-1.5 focus:border-amber-500/50 focus:ring-0">
                                                                <select name="status" class="bg-slate-800 border border-slate-700 rounded-lg text-xs text-white px-2 py-1.5 focus:border-amber-500/50 focus:ring-0">
                                                                    <option value="pending" @selected($reg->status === 'pending')>Pending</option>
                                                                    <option value="approved" @selected($reg->status === 'approved')>Approved</option>
                                                                    <option value="rejected" @selected($reg->status === 'rejected')>Rejected</option>
                                                                </select>
                                                                <label class="cursor-pointer text-slate-400 hover:text-amber-400 transition">
                                                                    <input type="file" name="proof_screenshot" accept="image/*" class="hidden">
                                                                    📷
                                                                </label>
                                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-[10px] font-gaming font-bold uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30 hover:bg-amber-500/30 transition-all">Update</button>
                                                            </form>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    @if($scrim->status === 'open' && Auth::user()?->team && $scrim->registrations_count < $scrim->max_teams)
                        <div data-aos="fade-up" data-aos-delay="200" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden sticky top-24">
                            <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                            <div class="p-6 text-center">
                                <div class="text-4xl mb-4">⚔️</div>
                                <h3 class="font-gaming text-lg font-bold text-white tracking-wider mb-2">JOIN THIS SCRIM</h3>
                                <p class="text-sm text-slate-400 mb-6">Your team <span class="font-bold text-amber-400">{{ Auth::user()->team->team_name }}</span> is ready!</p>
                                <form action="{{ route('registrations.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="scrim_id" value="{{ $scrim->id }}">
                                    <input type="hidden" name="team_id" value="{{ Auth::user()->team->id }}">
                                    <button type="submit" class="w-full py-3 rounded-lg font-gaming text-sm font-bold uppercase tracking-[0.15em] bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_25px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_35px_-3px_rgba(251,191,36,0.7)] transition-all duration-300">
                                        REGISTER NOW
                                    </button>
                                </form>
                            </div>
                        </div>
                    @elseif(!Auth::user()?->team)
                        <div data-aos="fade-up" data-aos-delay="200" class="bg-slate-900/60 backdrop-blur-sm border border-slate-700/50 rounded-xl overflow-hidden sticky top-24">
                            <div class="p-6 text-center">
                                <p class="text-sm text-slate-400">You need a team to register.</p>
                            </div>
                        </div>
                    @endif

                    @if($scrim->registrations->isNotEmpty())
                        <div data-aos="fade-up" data-aos-delay="250" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                            <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                            <div class="p-6">
                                <h3 class="font-gaming text-sm font-bold text-white tracking-wider mb-4">TEAM LINEUP</h3>
                                <div class="space-y-3">
                                    @foreach($scrim->registrations as $reg)
                                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-800/40 border border-slate-700/30">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-yellow-600 flex items-center justify-center text-xs font-bold text-black">
                                                {{ substr($reg->team?->team_name ?? '?', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-white">{{ $reg->team?->team_name }}</p>
                                                <p class="text-xs text-slate-500">{{ $reg->team?->user?->name }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
