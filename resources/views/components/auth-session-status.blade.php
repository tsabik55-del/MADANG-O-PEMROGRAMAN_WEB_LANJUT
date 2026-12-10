@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-3 py-2 text-[11px] font-semibold text-emerald-900']) }}>
        {{ $status }}
    </div>
@endif
