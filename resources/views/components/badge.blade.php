@props(['variant' => 'default', 'size' => 'md'])

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center font-medium rounded-full ' . $variantClasses() . ' ' . $sizeClasses()
]) }}>
    {{ $slot }}
</span>
