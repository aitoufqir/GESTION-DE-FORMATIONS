<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl font-semibold text-xs text-white uppercase tracking-widest action-add focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2 focus:ring-offset-slate-950 transition ease-in-out duration-150 btn-glow hover-lift']) }}>
    {{ $slot }}
</button>
