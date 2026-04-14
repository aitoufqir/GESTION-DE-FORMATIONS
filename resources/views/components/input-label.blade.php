@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-rose-100']) }}>
    {{ $value ?? $slot }}
</label>
