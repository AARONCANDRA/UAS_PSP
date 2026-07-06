<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-rose-400/30 bg-rose-600 px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-white shadow-lg shadow-rose-600/20 transition duration-150 hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
