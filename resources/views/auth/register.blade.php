<x-guest-layout>
    <div class="text-center mb-6">
        <svg class="w-10 h-10 mx-auto mb-3 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <div class="h-px bg-gradient-to-r from-transparent via-amber-500/60 to-transparent mb-4"></div>
        <h2 class="font-gaming text-2xl font-bold text-white tracking-[0.2em]">REGISTER</h2>
        <p class="text-slate-400 text-sm mt-1">Create your account to join the arena!</p>
        <div class="h-px bg-gradient-to-r from-transparent via-amber-500/60 to-transparent mt-4"></div>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="relative">
            <x-input-label for="name" :value="__('Name')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <x-text-input id="name" class="block mt-1 w-full pl-10" type="text" name="name" :value="old('name')" placeholder="Your in-game name" required autofocus autocomplete="name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-5 relative">
            <x-input-label for="email" :value="__('Email')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <x-text-input id="email" class="block mt-1 w-full pl-10" type="email" name="email" :value="old('email')" placeholder="you@example.com" required autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5 relative">
            <x-input-label for="password" :value="__('Password')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <x-text-input id="password" class="block mt-1 w-full pl-10" type="password" name="password" placeholder="Min. 8 characters" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5 relative">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <x-text-input id="password_confirmation" class="block mt-1 w-full pl-10" type="password" name="password_confirmation" placeholder="Repeat your password" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full py-3 rounded-lg font-gaming text-sm font-bold uppercase tracking-[0.2em] bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_25px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_35px_-3px_rgba(251,191,36,0.7)] transition-all duration-300 flex items-center justify-center gap-2">
                REGISTER <span>⚡</span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-700/50 text-center">
        <p class="text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition-all">Login</a>
        </p>
    </div>
</x-guest-layout>
