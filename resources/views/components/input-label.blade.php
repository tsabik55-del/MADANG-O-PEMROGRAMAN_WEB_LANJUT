@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-1 block text-[11px] font-bold text-ink-soft']) }}>
    {{ $value ?? $slot }}
</label>
