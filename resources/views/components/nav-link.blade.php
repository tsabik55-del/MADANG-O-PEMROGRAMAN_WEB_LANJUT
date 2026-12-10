@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-1.5 rounded-sm bg-ember px-3 py-2 text-xs font-extrabold text-ink shadow-[2px_2px_0_0_rgba(0,0,0,0.25)]'
            : 'inline-flex items-center gap-1.5 rounded-sm px-3 py-2 text-xs font-semibold text-brand-100 hover:bg-white/10 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
