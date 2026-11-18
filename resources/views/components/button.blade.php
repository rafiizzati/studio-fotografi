@props(['href' => null, 'variant' => 'primary', 'size' => 'md'])

@php
    $variants = [
        'primary' => 'bg-brass text-white hover:bg-brass-deep',
        'soft'    => 'bg-brass-soft text-brass-deep hover:bg-brass hover:text-white',
        'dark'    => 'bg-ink text-white hover:bg-ink-soft',
        'light'   => 'bg-paper text-ink hover:bg-white',
        'ghost'   => 'border border-ink/20 text-ink hover:border-ink hover:bg-white',
    ];
    $sizes = [
        'sm' => 'px-4 py-2 text-xs',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-8 py-4 text-base',
    ];
    $class = 'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $class]) }}>{{ $slot }}</button>
@endif
