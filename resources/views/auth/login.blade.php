<x-guest-layout>
    <div class="text-center mb-6">
        <svg class="w-10 h-10 mx-auto mb-3 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 8l9 5 9-5-9-5zM3 13l9 5 9-5M3 18l9 5 9-5"/>
        </svg>
        <div class="h-px bg-gradient-to-r from-transparent via-amber-500/60 to-transparent mb-4"></div>
        <h2 class="font-gaming text-2xl font-bold text-white tracking-[0.2em]">LOGIN</h2>
        <p class="text-slate-400 text-sm mt-1">Welcome back, commander!</p>
        <div class="h-px bg-gradient-to-r from-transparent via-amber-500/60 to-transparent mt-4"></div>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="relative">
            <x-input-label for="email" :value="__('Email')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <x-text-input id="email" class="block mt-1 w-full pl-10" type="email" name="email" :value="old('email')" placeholder="you@example.com" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5 relative">
            <x-input-label for="password" :value="__('Password')" class="mb-1" />
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <x-text-input id="password" class="block mt-1 w-full pl-10" type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded bg-slate-800 border-slate-700 text-amber-500 focus:ring-amber-500/30 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-slate-400">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm text-slate-500 hover:text-amber-400 transition-all" href="{{ route('password.request') }}">
                    {{ __('Forgot?') }}
                </a>
            @endif
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full py-3 rounded-lg font-gaming text-sm font-bold uppercase tracking-[0.2em] bg-gradient-to-r from-amber-500 to-yellow-500 text-black hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_25px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_35px_-3px_rgba(251,191,36,0.7)] transition-all duration-300 flex items-center justify-center gap-2">
                LOGIN <span>⚡</span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-700/50">
        <div class="text-center">
            <p class="text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition-all">Register</a>
            </p>
        </div>

        <details class="mt-4 group">
            <summary class="text-xs text-center text-slate-600 hover:text-slate-400 cursor-pointer transition-all list-none font-gaming uppercase tracking-wider">
                ⚡ Quick Demo Login
            </summary>
            <div class="mt-3 p-3 rounded-lg bg-slate-800/40 border border-slate-700/30 text-xs space-y-1.5">
                <p class="text-slate-500 font-semibold mb-1">Demo Accounts:</p>
                <div class="flex justify-between text-slate-400"><span>Admin:</span><span class="text-amber-400">steven@batamscrim.com / password</span></div>
                <div class="flex justify-between text-slate-400"><span>Player:</span><span class="text-amber-400">alirifqi@batamscrim.com / password</span></div>
            </div>
        </details>
    </div>
</x-guest-layout>
