@props(['service', 'studio' => null, 'cta' => 'Pesan slot'])

<article class="flex flex-col rounded-[1.75rem] border border-line bg-white p-3">
    <div class="relative">
        @if ($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}"
                 class="h-48 w-full rounded-[1.25rem] object-cover">
        @else
            <x-art :name="$service->name" class="h-48 rounded-[1.25rem]" />
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold backdrop-blur">
            {{ $service->duration_hours }} jam sesi
        </span>
    </div>

    <div class="flex flex-1 flex-col px-3 pb-3 pt-5">
        <h3 class="font-display text-xl font-semibold">{{ $service->name }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-mute">{{ $service->description }}</p>

        <div class="mt-6 flex items-end justify-between gap-3 border-t border-dashed border-line pt-4">
            <div>
                <p class="text-xs text-mute">Mulai dari</p>
                <p class="font-display text-xl font-semibold tabular-nums">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
            </div>
            <x-button :href="route('studio.booking', ['studio' => $studio ?? $service->studio, 'layanan' => $service->id])" variant="soft" size="sm" class="shrink-0">
                {{ $cta }}
            </x-button>
        </div>
    </div>
</article>
