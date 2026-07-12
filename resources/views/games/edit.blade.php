<x-app-layout>
    <x-slot name="header">
        <h1 class="font-gaming text-3xl font-bold text-white tracking-wider">EDIT GAME</h1>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-aos="fade-up" class="bg-slate-900/60 backdrop-blur-sm border border-amber-500/20 rounded-xl overflow-hidden">
                <div class="h-[2px] bg-gradient-to-r from-amber-500/0 via-amber-400 to-amber-500/0"></div>
                <div class="p-6">
                    <form action="{{ route('games.update', $game) }}" method="POST" class="space-y-6">
                        @csrf @method('PUT')

                        <div>
                            <x-input-label for="name" :value="__('Game Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $game->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="genre" :value="__('Genre')" />
                            <x-text-input id="genre" class="block mt-1 w-full" type="text" name="genre" :value="old('genre', $game->genre)" required />
                            <x-input-error :messages="$errors->get('genre')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('games.index') }}" class="text-sm font-semibold text-slate-400 hover:text-amber-400 transition-all">Cancel</a>
                            <x-primary-button>{{ __('Update') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
