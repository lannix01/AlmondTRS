<button {{ $attributes->merge(['type' => 'submit', 'class' => 'font-ui inline-flex items-center rounded-xl border border-slate-950 bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition duration-150 ease-in-out hover:bg-black focus:outline-none focus:ring-2 focus:ring-slate-950 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
