@props(['studio'])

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
            <x-button :href="route('studio.booking', $studio)">Booking di {{ $studio->name }}</x-button>
            <x-button data-close variant="ghost">Tutup</x-button>
        </div>
    </div>
</dialog>