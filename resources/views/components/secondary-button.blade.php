<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-ghost px-4 py-2 text-xs']) }}>
    {{ $slot }}
</button>
