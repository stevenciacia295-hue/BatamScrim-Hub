<x-app-layout>
    <x-slot name="header">
        <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">EDIT SCRIM</h1>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($errors->any())
                <div data-aos="fade-down" class="mb-6 px-5 py-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm backdrop-blur-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div data-aos="fade-up" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                <div class="p-6">
                    <form action="{{ route('scrims.update', $scrim) }}" method="POST" class="space-y-6">
                        @csrf @method('PUT')

                        <div>
                            <x-input-label for="game_id" :value="__('Game')" />
                            <select id="game_id" name="game_id" class="block mt-1 w-full bg-slate-800/60 border-slate-700/50 focus:border-amber-500/50 focus:ring-amber-500/30 rounded-md shadow-sm text-white" required>
                                <option value="" class="bg-slate-800">Select Game</option>
                                @foreach($games as $game)
                                    <option value="{{ $game->id }}" class="bg-slate-800" @selected(old('game_id', $scrim->game_id) == $game->id)>{{ $game->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('game_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $scrim->title)" required />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="schedule_date" :value="__('Schedule Date')" />
                                <x-text-input id="schedule_date" class="block mt-1 w-full" type="date" name="schedule_date" :value="old('schedule_date', $scrim->schedule_date)" required />
                                <x-input-error :messages="$errors->get('schedule_date')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="schedule_time" :value="__('Schedule Time')" />
                                <x-text-input id="schedule_time" class="block mt-1 w-full" type="time" name="schedule_time" :value="old('schedule_time', \Carbon\Carbon::parse($scrim->schedule_time)->format('H:i'))" required />
                                <x-input-error :messages="$errors->get('schedule_time')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="max_teams" :value="__('Max Teams')" />
                            <x-text-input id="max_teams" class="block mt-1 w-full" type="number" name="max_teams" :value="old('max_teams', $scrim->max_teams)" min="2" required />
                            <x-input-error :messages="$errors->get('max_teams')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full bg-slate-800/60 border-slate-700/50 focus:border-amber-500/50 focus:ring-amber-500/30 rounded-md shadow-sm text-white">
                                <option value="open" class="bg-slate-800" @selected(old('status', $scrim->status) === 'open')>Open</option>
                                <option value="ongoing" class="bg-slate-800" @selected(old('status', $scrim->status) === 'ongoing')>Ongoing</option>
                                <option value="completed" class="bg-slate-800" @selected(old('status', $scrim->status) === 'completed')>Completed</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('scrims.show', $scrim) }}" class="text-sm font-semibold text-slate-400 hover:text-amber-400 transition-all">Cancel</a>
                            <x-primary-button>{{ __('Update Scrim') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
