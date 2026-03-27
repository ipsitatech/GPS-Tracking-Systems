<button {{ $attributes->merge(['type' => 'submit', 'class' => 'vibrant-gradient inline-flex items-center px-8 py-3 rounded-2xl font-black text-xs text-white uppercase tracking-widest hover:scale-105 active:scale-95 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 focus:ring-offset-slate-900 disabled:opacity-25 transition-all shadow-xl shadow-indigo-600/20']) }}>
    {{ $slot }}
</button>
