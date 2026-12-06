@props(['studio', 'services', 'equipmentCount' => 0, 'kategori' => null])

@php
    $categories = $services->pluck('category')->filter()->unique()->values();
    $cover = $services->first(fn ($s) => $s->category === $kategori) ?? $services->first();
@endphp

<article class="flex flex-col rounded-[1.75rem] border border-line bg-white p-3">
    <div class="relative">
        @if ($cover->image)
            <img src="{{ asset('storage/' . $cover->image) }}" alt="{{ $studio->name }}"
                 class="h-44 w-full rounded-[1.25rem] object-cover">
        @else
            <x-art :name="$cover->category ?? $cover->name" class="h-44 rounded-[1.25rem]" />
        @endif

        @if ($studio->city)
            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold backdrop-blur">{{ $studio->city }}</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col px-3 pb-3 pt-5">
        <h3 class="font-display text-xl font-semibold">{{ $studio->name }}</h3>

        @if ($studio->description)
            <p class="mt-1.5 text-sm leading-relaxed text-mute">{{ $studio->description }}</p>
        @endif

        {{-- Apa saja yang disediakan studio ini --}}
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($categories as $category)
                <li class="rounded-full px-3 py-1 text-xs font-semibold {{ $category === $kategori ? 'bg-brass text-white' : 'bg-brass-soft text-brass-deep' }}">{{ $category }}</li>
            @endforeach
        </ul>

        <p class="mt-3 text-xs text-mute">
            {{ $services->count() }} paket foto
            @if ($equipmentCount > 0)
                · {{ $equipmentCount }} alat sewa
            @endif
        </p>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-dashed border-line pt-4">
            <div>
                <p class="text-xs text-mute">Paket mulai</p>
                <p class="font-display text-xl font-semibold tabular-nums">Rp {{ number_format($services->min('price'), 0, ',', '.') }}</p>
            </div>
            <x-button :href="route('studio.show', $studio)" variant="soft" size="sm" class="shrink-0">Lihat paket</x-button>
        </div>
    </div>
</article>