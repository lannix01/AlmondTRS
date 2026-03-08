@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-ui text-sm font-medium text-slate-600']) }}>
        {{ $status }}
    </div>
@endif
