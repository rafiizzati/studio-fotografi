<x-public-layout title="Layanan – Studio Fotografi">

    <section class="mx-auto max-w-6xl px-5 pt-12 md:pt-20">
        <h1 class="max-w-3xl font-display text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl">
            Abadikan momen berharga
        </h1>
        <p class="mt-5 max-w-xl text-lg leading-relaxed text-mute">
            Layanan fotografi dengan arahan gaya yang santai dan pencahayaan yang rapi.
            Pilih paket yang sesuai, lalu pesan slot yang kamu mau.
        </p>
    </section>

    <section class="mx-auto mt-12 max-w-6xl px-5">
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <x-service-card :service="$service" cta="Pilih jadwal" />
            @empty
                <x-empty-state title="Belum ada layanan aktif" text="Paket foto akan muncul di sini setelah ditambahkan." />
            @endforelse
        </div>
    </section>

    <section class="mx-auto mt-20 max-w-6xl px-5">
        <div class="grid items-center gap-6 rounded-[2rem] bg-brass-soft p-8 md:grid-cols-[1fr_auto] md:p-12">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight md:text-3xl">Butuh konsep khusus?</h2>
                <p class="mt-2 max-w-xl leading-relaxed text-ink/70">
                    Lookbook fashion, kampanye brand, atau sesi di luar kota? Ceritakan idemu,
                    nanti kami bantu susun konsepnya.
                </p>
            </div>
            <x-button href="https://wa.me/" target="_blank" rel="noopener" variant="dark" size="lg">
                Konsultasi lewat WhatsApp
            </x-button>
        </div>
    </section>

</x-public-layout>
