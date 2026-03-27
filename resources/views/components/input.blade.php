@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-slate-800/50 border-slate-700 text-white placeholder-slate-500 rounded-2xl shadow-sm focus:border-cyan-400 focus:ring focus:ring-cyan-400/20 transition-all']) !!}>
