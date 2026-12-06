<x-public-layout title="Pesanan dibuat">

    <section class="mx-auto max-w-xl px-5 pb-6 pt-12 md:pt-20">
        <div class="text-center">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sage/15 text-sage">
                <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </span>
            <h1 class="mt-5 font-display text-4xl font-semibold tracking-tight md:text-5xl">Pesanan dibuat</h1>
            <p class="mt-3 text-mute">Nomor pesanan <b class="text-ink">{{ $order->order_number }}</b></p>
        </div>

        {{-- Tiket --}}
        <div class="relative mt-10 rounded-[2rem] border border-line bg-white p-6 md:p-8">

            <p class="text-sm text-mute">Studio</p>
            <p class="mt-1 font-display text-xl font-semibold">{{ $order->studio?->name ?? '-' }}</p>

            <p class="mt-6 text-sm text-mute">Jadwal</p>
            <p class="mt-1 font-display text-xl font-semibold">{{ $order->scheduled_at->locale('id')->translatedFormat('l, d F Y · H:i') }} WIB</p>

            <div class="mt-8 space-y-3 border-t border-dashed border-line pt-6">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 text-sm">
                        <span>{{ $item->name_snapshot }}</span>
                        <span class="font-semibold tabular-nums">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-between border-t border-dashed border-line pt-6">
                <span class="font-semibold">Total</span>
                <span class="font-display text-2xl font-semibold tabular-nums">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <p class="mt-4 rounded-2xl bg-brass-soft p-4 text-center text-sm text-ink/75">
            Status: <b class="text-brass-deep">Menunggu pembayaran</b>
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-button :href="route('home')" variant="ghost">Ke beranda</x-button>
            <x-button :href="route('dashboard')">Dashboard</x-button>
        </div>
    </section>

</x-public-layout>
