<button {{ $attributes->merge(['type' => 'button', 'class' => 'font-ui inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-800 shadow-sm transition duration-150 ease-in-out hover:border-slate-950 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
