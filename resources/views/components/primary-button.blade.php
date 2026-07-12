<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-amber-500 to-yellow-500 border-0 rounded-lg font-gaming text-xs font-bold text-black uppercase tracking-wider hover:from-amber-400 hover:to-yellow-400 shadow-[0_0_20px_-5px_rgba(251,191,36,0.5)] hover:shadow-[0_0_30px_-3px_rgba(251,191,36,0.7)] transition-all duration-300']) }}>
    {{ $slot }}
</button>
