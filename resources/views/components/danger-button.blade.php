<button {{ $attributes->merge(['type' => 'submit', 'class' => 'font-ui inline-flex items-center rounded-xl border border-red-700 bg-red-700 px-5 py-3 text-sm font-semibold text-white transition duration-150 ease-in-out hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
