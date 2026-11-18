{{-- $detail = true  -> tombol membuka dialog detail (halaman Sewa Alat)
     $detail = false -> tombol menuju halaman Sewa Alat (beranda)        --}}
@props(['item', 'detail' => false])

<article class="flex flex-col rounded-[1.75rem] border border-line bg-white p-3 data-[hidden=true]:hidden"
    @if ($detail)
        data-gear
        data-brand="{{ $item->brand }}"
        data-name="{{ $item->name }}"
        data-price="{{ $item->rental_price_per_day }}"
        data-spec="{{ $item->specification }}"
        data-stock="{{ $item->stock }}"
    @endif
>
    <div class="relative">
        @if ($item->image)
            <img data-media src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                 class="h-40 w-full rounded-[1.25rem] object-cover">
        @else
            <x-art data-media :name="$item->name" kind="gear" class="h-40 rounded-[1.25rem]" />
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold backdrop-blur">{{ $item->brand }}</span>
    </div>

    <div class="flex flex-1 flex-col px-3 pb-3 pt-4">
        <p class="flex items-center gap-1.5 text-xs font-semibold {{ $item->stock > 1 ? 'text-sage' : 'text-[#B36A0B]' }}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            {{ $item->stock > 1 ? 'Tersedia' : 'Sisa 1 unit' }}
        </p>
        <h3 class="mt-1 font-display text-lg font-semibold leading-snug">{{ $item->name }}</h3>
        <p class="mt-1 flex-1 text-sm leading-relaxed text-mute">{{ $item->specification }}</p>

        <div class="mt-5 flex items-center justify-between gap-3 border-t border-dashed border-line pt-4">
            <p class="font-display text-lg font-semibold tabular-nums">
                Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}
                <span class="font-body text-xs font-medium text-mute">/ hari</span>
            </p>

            @if ($detail)
                <x-button data-open-detail variant="soft" size="sm" class="shrink-0">Lihat detail</x-button>
            @else
                <x-button :href="route('sewa-alat')" variant="soft" size="sm" class="shrink-0">Lihat detail</x-button>
            @endif
        </div>
    </div>
</article>
