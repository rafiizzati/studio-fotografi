<x-public-layout title="Sewa Alat – Studio Fotografi">

    <section class="mx-auto grid max-w-6xl gap-8 px-5 pt-12 md:pt-20 lg:grid-cols-[1.2fr_1fr] lg:items-end">
        <div>
            <h1 class="font-display text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl">Sewa alat</h1>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-mute">
                Kamera, lensa, dan lighting yang siap dipakai. Lihat spesifikasinya di sini; alat bisa ditambahkan saat kamu booking sesi foto.
            </p>
        </div>

        <div class="rounded-3xl bg-brass-soft p-6">
            <p class="font-display text-lg font-semibold">Syarat sewa</p>
            <ul class="mt-3 space-y-2 text-sm text-ink/75">
                @foreach (['Cukup e-KTP', 'Deposit jaminan', 'Fungsi alat dicek bersama sebelum serah terima'] as $syarat)
                    <li class="flex items-center gap-2.5">
                        <svg viewBox="0 0 20 20" class="h-4 w-4 flex-none text-brass-deep" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10.5l4 4 8-9"/></svg>
                        {{ $syarat }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Filter merek --}}
    <section class="mx-auto mt-10 max-w-6xl px-5">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter merek">
            @foreach ($equipment->pluck('brand')->unique()->sort()->prepend('Semua') as $brand)
                <button type="button" data-chip="{{ $brand }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        class="rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-mute transition hover:border-brass hover:text-brass aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white">
                    {{ $brand }}
                </button>
            @endforeach
        </div>
    </section>

    {{-- Daftar alat --}}
    <section class="mx-auto mt-6 max-w-6xl px-5 pb-12">
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($equipment as $item)
                <x-gear-card :item="$item" :detail="true" />
            @empty
                <x-empty-state title="Belum ada alat tersedia" text="Alat sewa akan muncul di sini setelah stoknya diisi." />
            @endforelse
        </div>
    </section>

    {{-- Detail alat --}}
    <dialog id="gear-dialog"
            class="m-auto max-h-[92vh] w-[calc(100%-2rem)] max-w-lg overflow-auto rounded-[2rem] bg-white p-0 text-ink shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <div class="p-3"><div id="gd-media"></div></div>

        <div class="px-6 pb-6 pt-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p id="gd-brand" class="text-xs font-semibold text-brass-deep"></p>
                    <h2 id="gd-name" class="font-display text-2xl font-semibold leading-snug"></h2>
                </div>
                <button type="button" data-close aria-label="Tutup"
                        class="grid h-9 w-9 flex-none place-items-center rounded-full border border-line transition hover:bg-paper">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <p id="gd-spec" class="mt-3 text-sm leading-relaxed text-mute"></p>

            <dl class="mt-5 grid grid-cols-2 gap-4 border-y border-dashed border-line py-4 text-sm">
                <div><dt class="text-mute">Harga sewa</dt><dd id="gd-price" class="font-display text-lg font-semibold tabular-nums"></dd></div>
                <div><dt class="text-mute">Ketersediaan</dt><dd id="gd-stock" class="font-semibold"></dd></div>
            </dl>

            <p class="mt-4 text-sm leading-relaxed text-mute">
                Ingin memakai alat ini di sesi fotomu? Pilih di langkah 4 saat booking.
                Cukup e-KTP dan deposit jaminan; fungsi alat dicek bersama sebelum serah terima.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <x-button :href="route('booking')">Booking sesi foto</x-button>
                <x-button data-close variant="ghost">Tutup</x-button>
            </div>
        </div>
    </dialog>

</x-public-layout>
