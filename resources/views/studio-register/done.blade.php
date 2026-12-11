<x-public-layout title="Pengajuan terkirim">

    <section class="mx-auto max-w-xl px-5 pt-16 text-center md:pt-24">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sage/15 text-sage">
            <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </span>

        <h1 class="mt-5 font-display text-4xl font-semibold tracking-tight">Pengajuan terkirim</h1>
        <p class="mt-3 text-mute">
            Pengajuan studiomu berstatus <b class="text-ink">menunggu</b> dan sedang ditinjau.
            Kami akan menghubungi lewat WhatsApp atau email yang kamu isi.
        </p>

        <div class="mt-8">
            <x-button :href="route('home')" variant="ghost">Kembali ke beranda</x-button>
        </div>
    </section>

</x-public-layout>