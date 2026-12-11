<x-public-layout :title="$studio->name">

    {{-- Kepala studio --}}
    <section class="mx-auto max-w-6xl px-5 pt-10 md:pt-16">
        <a href="{{ route('home') }}#studio" class="text-sm font-semibold text-brass underline-offset-4 hover:underline">Semua studio</a>

         @if ($studio->logoUrl())
            <img src="{{ $studio->logoUrl() }}" alt="Logo {{ $studio->name }}" class="mt-6 h-16 w-16 rounded-2xl border border-line object-cover">
        @endif

        @if ($studio->city)
            <p class="mt-4 text-sm font-semibold text-brass-deep">{{ $studio->city }}</p>
        @endif

        <h1 class="mt-1 font-display text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl">{{ $studio->name }}</h1>

        @if ($studio->description)
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-mute">{{ $studio->description }}</p>
        @endif

        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('studio.booking', $studio)">Booking sesi</x-button>
            <x-button href="#paket" variant="ghost">Lihat paket</x-button>
            @if ($equipment->isNotEmpty())
                <x-button href="#alat" variant="ghost">Alat sewa</x-button>
            @endif
            @if ($studio->whatsappUrl())
                <x-button :href="$studio->whatsappUrl()" target="_blank" rel="noopener" variant="ghost">Chat WhatsApp</x-button>
            @endif
        </div>
    </section>

    {{-- Paket --}}
    <section id="paket" class="mx-auto max-w-6xl scroll-mt-20 px-5 pt-16">
        <h2 class="mb-8 font-display text-3xl font-semibold tracking-tight md:text-4xl">Paket foto</h2>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <x-service-card :service="$service" :studio="$studio" />
            @empty
                <x-empty-state title="Belum ada paket" text="Studio ini belum menambahkan paket foto." />
            @endforelse
        </div>
    </section>

    {{-- Alat sewa --}}
    @if ($equipment->isNotEmpty())
        <section id="alat" class="mx-auto max-w-6xl scroll-mt-20 px-5 pt-20">
            <div class="mb-8">
                <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Alat sewa</h2>
                <p class="mt-2 text-mute">Harga per hari, cukup e-KTP dan deposit jaminan.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($equipment as $item)
                    <x-gear-card :item="$item" />
                @endforeach
            </div>
        </section>

        <x-gear-dialog :studio="$studio" />
    @endif

</x-public-layout>