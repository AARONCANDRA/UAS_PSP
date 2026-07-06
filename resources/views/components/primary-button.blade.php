<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-amber-300/40 bg-amber-400 px-4 py-2.5 text-xs font-extrabold uppercase tracking-[0.18em] text-slate-950 shadow-lg shadow-amber-400/20 transition duration-150 hover:bg-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
