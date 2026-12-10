@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-2 rounded-md bg-ember px-3 py-2.5 text-xs font-extrabold text-ink shadow-[2px_2px_0_0_rgba(0,0,0,0.25)]'
            : 'flex items-center gap-2 rounded-md border-[1.5px] border-brand-700/70 bg-brand-950/40 px-3 py-2.5 text-xs font-semibold text-brand-100 hover:border-ember hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
