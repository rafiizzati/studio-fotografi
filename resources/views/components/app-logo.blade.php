
@props([
    'sidebar' => false,
])

@if ($sidebar)
    <flux:sidebar.brand
        name="Studio Fotografi"
        {{ $attributes }}
    >
        <x-slot name="logo">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo Studio Fotografi"
                class="h-10 w-10 object-contain"
            />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand
        name="Studio Fotografi"
        {{ $attributes }}
    >
        <x-slot name="logo">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo Studio Fotografi"
                class="h-8 w-8 object-contain"
            />
        </x-slot>
    </flux:brand>
@endif
