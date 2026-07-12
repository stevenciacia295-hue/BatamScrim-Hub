@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-800/60 border-slate-700/50 focus:border-amber-500/50 focus:ring-amber-500/30 rounded-md shadow-sm text-white placeholder-slate-500']) }}>
