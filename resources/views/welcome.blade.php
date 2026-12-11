@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $semuaLayanan = $services->collapse();
    $semuaAlat = $equipment->collapse();

    $hargaLayanan = $semuaLayanan->count() ? $rp($semuaLayanan->min('price')) : null;
    $hargaAlat = $semuaAlat->count() ? $rp($semuaAlat->min('rental_price_per_day')) . ' / hari' : null;

    $langkah = [
        ['Pilih studio', 'Lihat studio apa saja yang tersedia dan jenis foto yang mereka tawarkan.'],
        ['Pilih paket dan jadwal', 'Pilih paket, tanggal, dan sesi pagi, siang, atau sore.'],
        ['Tambah alat', 'Butuh kamera, lensa, atau lighting ekstra? Tandai saja, harganya per hari.'],
        ['Datang dan terima hasil', 'Preview dikirim lewat cloud drive di hari sesi selesai.'],
    ];
@endphp

<x-public-layout title="Studio Fotografi">

    {{-- Hero --}}
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-5 pb-8 pt-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-16 lg:pt-16">
        <div>
            <h1 class="font-display text-5xl font-semibold leading-[1.02] tracking-tight sm:text-6xl lg:text-7xl">
                Abadikan momen, lengkapi perlengkapan kreatifmu
            </h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-mute">
                Pilih studio foto yang cocok dan sewa kamera, lensa, serta lighting dari berbagai studio dalam satu tempat.
            </p>

            <div class="mt-9 flex flex-wrap gap-3">
                <x-button href="#studio" size="lg">Pilih studio</x-button>
            </div>

            <ul class="mt-10 space-y-2.5 text-sm text-mute">
                @foreach (['Tiap studio punya keahlian dan paket sendiri', 'Fungsi alat dicek bersama sebelum serah terima'] as $poin)
                    <li class="flex items-center gap-2.5">
                        <svg viewBox="0 0 20 20" class="h-4 w-4 flex-none text-sage" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10.5l4 4 8-9"/></svg>
                        {{ $poin }}
                    </li>
                @endforeach
            </ul>
        </div>

        <x-viewfinder :service="$hargaLayanan ? 'Mulai ' . $hargaLayanan : null"
                      :rent="$hargaAlat ? 'Mulai ' . $hargaAlat : null"
                      class="mx-auto aspect-[4/5] w-full max-w-md sm:aspect-[5/4] sm:max-w-none lg:aspect-[4/5]" />
    </section>

    {{-- Daftar studio --}}
    <section id="studio" class="mx-auto max-w-6xl scroll-mt-20 px-5 pt-20">
        <div class="mb-6">
            <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Pilih studio</h2>
            <p class="mt-2 text-mute">Cari berdasarkan jenis foto yang kamu butuhkan.</p>
        </div>

        {{-- Filter jenis foto --}}
        <div class="mb-8 flex flex-wrap gap-2" role="group" aria-label="Filter jenis foto">
            @foreach (array_merge([null], \App\Support\ServiceCategory::ALL) as $category)
                @php $aktif = $category === $kategori; @endphp
                <a href="{{ ($category ? route('home', ['kategori' => $category]) : route('home')) . '#studio' }}"
                   @if ($aktif) aria-current="true" @endif
                   class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $aktif ? 'border-ink bg-ink text-white' : 'border-line bg-white text-mute hover:border-brass hover:text-brass' }}">
                    {{ $category ?? 'Semua' }}
                </a>
            @endforeach
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($studios as $studio)
                <x-studio-card
                    :studio="$studio"
                    :services="$services->get($studio->id)"
                    :equipment-count="$equipment->get($studio->id)?->count() ?? 0"
                    :kategori="$kategori" />
            @empty
                <x-empty-state
                    title="Belum ada studio untuk kategori ini"
                    text="Coba pilih jenis foto lain, atau lihat semua studio." />
            @endforelse
        </div>
    </section>

    {{-- Cara pesan --}}
    <section class="mx-auto max-w-6xl px-5 pt-24">
        <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Pesan dalam empat langkah</h2>

        <ol class="mt-10 grid gap-8 md:grid-cols-4 md:gap-6">
            @foreach ($langkah as $i => [$judul, $isi])
                <li class="relative md:pr-4">
                    @if (! $loop->last)
                        <span class="absolute left-12 top-5 hidden h-px w-[calc(100%-3rem)] bg-line md:block" aria-hidden="true"></span>
                    @endif
                    <span class="relative grid h-10 w-10 place-items-center rounded-full bg-ink font-display text-base font-semibold text-white">{{ $i + 1 }}</span>
                    <h3 class="mt-4 font-display text-lg font-semibold">{{ $judul }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-mute">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </section>

        {{-- Ajak studio bergabung --}}
    <section class="mx-auto mt-24 max-w-6xl px-5">
        <div class="grid items-center gap-6 rounded-[2rem] bg-ink p-8 text-white md:grid-cols-[1fr_auto] md:p-12">
            <div>
                <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Punya studio foto?</h2>
                <p class="mt-2 max-w-xl text-white/65">Daftarkan studiomu, kirim portofolio, dan setelah disetujui studiomu tampil di sini untuk dipilih pelanggan.</p>
            </div>
            <x-button :href="route('studio.register')" size="lg" class="shrink-0">Daftarkan studio</x-button>
        </div>
    </section>
    
</x-public-layout>