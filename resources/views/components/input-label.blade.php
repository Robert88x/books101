@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs text-gray-700 dark:text-white/70 uppercase tracking-widest']) }}>
    {{ $value ?? $slot }}
</label>
