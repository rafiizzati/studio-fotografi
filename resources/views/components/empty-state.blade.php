@props(['title', 'text' => null])

<div {{ $attributes->class('col-span-full rounded-3xl border border-dashed border-line bg-white/60 px-6 py-14 text-center') }}>
    <svg viewBox="0 0 48 48" class="mx-auto h-10 w-10 text-brass" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="6" y="14" width="36" height="24" rx="5"/>
        <path d="M17 14l2.5-5h9L31 14"/>
        <circle cx="24" cy="26" r="6.5"/>
    </svg>
    <p class="mt-4 font-display text-lg font-semibold">{{ $title }}</p>
    @if ($text)
        <p class="mx-auto mt-1 max-w-sm text-sm text-mute">{{ $text }}</p>
    @endif
</div>
