<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-ink px-4 py-2 text-xs']) }}>
    {{ $slot }}
</button>
