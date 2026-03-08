@props(['value'])

<label {{ $attributes->merge(['class' => 'font-ui block text-sm font-semibold text-slate-700']) }}>
    {{ $value ?? $slot }}
</label>
