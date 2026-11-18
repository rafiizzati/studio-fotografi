@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $hargaLayanan = $services->count() ? $rp($services->min('price')) : null;
    $hargaAlat    = $equipment->count() ? $rp($equipment->min('rental_price_per_day')) . ' / hari' : null;

    $langkah = [
        ['Pilih paket', 'Wisuda, produk UMKM, atau prewedding. Lihat durasi dan harganya dulu.'],
        ['Tentukan jadwal', 'Pilih tanggal dan sesi pagi, siang, atau sore. Satu sesi untuk satu pesanan.'],
        ['Tambah alat', 'Butuh kamera, lensa, atau lighting ekstra? Tandai saja, harganya per hari.'],
        ['Datang dan terima hasil', 'Preview dikirim lewat cloud drive di hari sesi selesai.'],
    ];

    $alasan = [
        ['Peralatan selalu terawat', 'Setiap kamera dan lensa dibersihkan serta dicek fungsinya sebelum disewakan.',
            'M4 7h3l1.5-2h7L17 7h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1zM12 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z'],
        ['Fotografer berpengalaman', 'Tim fotografer kami menangani wedding, wisuda, dan foto produk.',
            'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0'],
        ['Hasil cepat', 'File preview dikirim lewat cloud drive di hari sesi selesai.',
            'M13 3L5 14h6l-1 7 8-11h-6z'],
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
                Sesi foto profesional dan sewa kamera, lensa, serta lighting dalam satu tempat.
            </p>

            <div class="mt-9 flex flex-wrap gap-3">
                <x-button :href="route('layanan')" size="lg">Lihat layanan</x-button>
                <x-button :href="route('sewa-alat')" variant="ghost" size="lg">Sewa alat</x-button>
            </div>

            <ul class="mt-10 space-y-2.5 text-sm text-mute">
                @foreach (['Fungsi alat dicek bersama sebelum serah terima', 'Preview hasil dikirim di hari sesi selesai'] as $poin)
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

    {{-- Paket populer --}}
    <section class="mx-auto max-w-6xl px-5 pt-20">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Paket studio populer</h2>
                <p class="mt-2 text-mute">Pilih paket, lalu pesan slot yang kamu mau.</p>
            </div>
            <a href="{{ route('layanan') }}" class="shrink-0 text-sm font-semibold text-brass underline-offset-4 hover:underline">Lihat semua</a>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services->take(3) as $service)
                <x-service-card :service="$service" />
            @empty
                <x-empty-state title="Belum ada layanan aktif" text="Paket foto akan muncul di sini setelah ditambahkan." />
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

    {{-- Sewa alat --}}
    <section id="sewa-alat" class="mx-auto max-w-6xl scroll-mt-20 px-5 pt-24">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Kamera dan lensa pilihan</h2>
                <p class="mt-2 text-mute">Harga per hari, cukup e-KTP dan deposit jaminan.</p>
            </div>
            <a href="{{ route('sewa-alat') }}" class="shrink-0 text-sm font-semibold text-brass underline-offset-4 hover:underline">Semua alat</a>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($equipment->take(3) as $item)
                <x-gear-card :item="$item" />
            @empty
                <x-empty-state title="Belum ada alat tersedia" text="Alat sewa akan muncul di sini setelah stoknya diisi." />
            @endforelse
        </div>
    </section>

    {{-- Kenapa memilih kami --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-5 pt-24 lg:grid-cols-[.8fr_1.2fr] lg:gap-16">
        <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Kenapa memilih kami</h2>

        <div class="divide-y divide-line border-y border-line">
            @foreach ($alasan as [$judul, $isi, $ikon])
                <div class="flex gap-5 py-6">
                    <span class="grid h-12 w-12 flex-none place-items-center rounded-2xl bg-brass-soft text-brass-deep">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-semibold">{{ $judul }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-mute">{{ $isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto mt-24 max-w-6xl px-5">
        <div class="overflow-hidden rounded-[2rem] bg-ink text-white">
            <div class="perf mt-3" aria-hidden="true"></div>
            <div class="flex flex-col items-start justify-between gap-6 px-6 py-10 md:flex-row md:items-center md:px-12 md:py-14">
                <div>
                    <h2 class="font-display text-3xl font-semibold tracking-tight md:text-4xl">Siap mengabadikan momen Anda?</h2>
                    <p class="mt-2 text-white/65">Masuk ke akun untuk memesan sesi foto atau menyewa alat.</p>
                </div>
                <x-button :href="auth()->check() ? route('dashboard') : route('login')" size="lg" class="shrink-0">
                    {{ auth()->check() ? 'Buka dashboard' : 'Masuk sekarang' }}
                </x-button>
            </div>
            <div class="perf mb-3" aria-hidden="true"></div>
        </div>
    </section>

</x-public-layout>
