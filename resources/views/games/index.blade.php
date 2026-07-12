<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">GAMES</h1>
                <p class="text-slate-400 text-sm mt-1">Manage all tournament game titles</p>
            </div>
            <a href="{{ route('games.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-gaming text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_20px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_30px_-3px_rgba(251,191,36,0.7)] transition-all duration-300">
                + Add Game
            </a>
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div data-aos="fade-down" class="mb-6 px-5 py-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm font-semibold backdrop-blur-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div data-aos="fade-up" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                <div class="p-6">
                    @if($games->isEmpty())
                        <p class="text-slate-500 text-center py-8">No games found. Create your first game!</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="border-b border-slate-700/50 text-xs font-gaming uppercase tracking-wider text-slate-500">
                                        <th class="py-3 px-4">Name</th>
                                        <th class="py-3 px-4">Genre</th>
                                        <th class="py-3 px-4">Scrims</th>
                                        <th class="py-3 px-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($games as $game)
                                        <tr class="border-b border-slate-800/50 hover:bg-slate-800/30 transition">
                                            <td class="py-3 px-4 font-bold text-white">{{ $game->name }}</td>
                                            <td class="py-3 px-4 text-slate-400">{{ $game->genre }}</td>
                                            <td class="py-3 px-4 text-slate-400">{{ $game->scrims_count }}</td>
                                            <td class="py-3 px-4 space-x-3">
                                                <a href="{{ route('games.edit', $game) }}" class="text-amber-400 hover:text-amber-300 font-semibold text-xs uppercase tracking-wider">Edit</a>
                                                <form action="{{ route('games.destroy', $game) }}" method="POST" class="inline" onsubmit="return confirm('Delete this game?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-300 font-semibold text-xs uppercase tracking-wider">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
