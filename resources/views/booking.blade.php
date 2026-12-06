@php
    $opsi = 'block cursor-pointer';
    $kartu = 'flex items-center justify-between gap-4 rounded-2xl border border-line bg-white p-4 transition hover:border-brass/60 peer-checked:border-brass peer-checked:bg-brass-soft peer-checked:ring-2 peer-checked:ring-brass/25 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brass';
    $judul = 'flex items-center gap-3 font-display text-xl font-semibold';
    $nomor = 'grid h-8 w-8 place-items-center rounded-full bg-ink text-sm text-white';
@endphp

<x-public-layout title="Booking – LUMINA STUDIO">

    <section class="mx-auto max-w-6xl px-5 pb-12 pt-12 md:pt-20">
          <a href="{{ route('studio.show', $studio) }}" class="text-sm font-semibold text-brass underline-offset-4 hover:underline">{{ $studio->name }}</a>
        <h1 class="max-w-3xl font-display text-4xl font-semibold leading-[1.05] tracking-tight md:text-6xl">
            Pilih layanan dan jadwal
        </h1>

        @if ($errors->any())
            <div class="mt-8 max-w-2xl rounded-2xl border border-[#F2C4B5] bg-[#FBEDE8] p-4 text-sm text-[#8A2F10]" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="booking-form" method="POST" action="{{ route('studio.booking.store', $studio) }}"
              class="mt-10 grid gap-10 lg:grid-cols-[1fr_22rem] lg:items-start lg:gap-14">
            @csrf

            <div class="space-y-12">

                {{-- 1. Layanan --}}
                <fieldset>
                    <legend class="{{ $judul }} mb-4"><span class="{{ $nomor }}">1</span> Layanan</legend>
                    <div class="grid gap-3">
                        @foreach ($services as $s)
                            <label class="{{ $opsi }}">
                                <input type="radio" name="service_id" value="{{ $s->id }}"
                                       data-price="{{ $s->price }}" data-name="{{ $s->name }}"
                                       class="peer sr-only" required
                                       @checked((int) old('service_id', $pilihLayanan) === $s->id)>
                                <div class="{{ $kartu }}">
                                    <div>
                                        <p class="font-semibold">{{ $s->name }}</p>
                                        <p class="text-xs text-mute">Durasi {{ $s->duration_hours }} jam</p>
                                    </div>
                                    <p class="font-display font-semibold tabular-nums">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- 2. Tanggal --}}
                <div>
                    <label for="tanggal" class="{{ $judul }} mb-4"><span class="{{ $nomor }}">2</span> Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required
                           min="{{ now()->toDateString() }}" value="{{ old('tanggal') }}"
                           class="w-full rounded-2xl border border-line bg-white px-4 py-3.5 transition focus:border-brass focus:outline-2 focus:outline-brass/30">
                </div>

                {{-- 3. Sesi --}}
                <fieldset>
                    <legend class="{{ $judul }} mb-4"><span class="{{ $nomor }}">3</span> Sesi</legend>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($sesi as $key => $s)
                            <label class="{{ $opsi }}">
                                <input type="radio" name="sesi" value="{{ $key }}"
                                       data-label="{{ $s['label'] }}" data-jam="{{ $s['jam'] }}"
                                       class="peer sr-only" required
                                       @checked(old('sesi') === $key)>
                                <div class="rounded-2xl border border-line bg-white px-3 py-4 text-center transition hover:border-brass/60 peer-checked:border-brass peer-checked:bg-brass peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brass">
                                    <p class="font-semibold">{{ $s['label'] }}</p>
                                    <p class="text-xs opacity-80">{{ $s['jam'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- 4. Alat tambahan --}}
                <fieldset>
                    <legend class="{{ $judul }}"><span class="{{ $nomor }}">4</span> Sewa alat tambahan</legend>
                    <p class="mb-4 mt-1 text-sm text-mute">Opsional. Harga per hari.</p>
                    <div class="grid gap-3">
                        @foreach ($equipment as $e)
                            <label class="{{ $opsi }}">
                                <input type="checkbox" name="equipment_ids[]" value="{{ $e->id }}"
                                       data-price="{{ $e->rental_price_per_day }}" data-name="{{ $e->name }}"
                                       class="peer sr-only"
                                       @checked(in_array($e->id, (array) old('equipment_ids', $pilihAlat)))>
                                <div class="{{ $kartu }}">
                                    <div>
                                        <p class="font-semibold">{{ $e->name }}</p>
                                        <p class="text-xs text-mute">{{ $e->brand }} · {{ $e->specification }}</p>
                                    </div>
                                    <p class="font-display font-semibold tabular-nums">Rp {{ number_format($e->rental_price_per_day, 0, ',', '.') }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan --}}
            <aside class="rounded-[2rem] bg-ink p-6 text-white lg:sticky lg:top-24">
                <p class="font-display text-xl font-semibold">Ringkasan pesanan</p>

                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="text-white/60">Layanan</dt>
                        <dd class="mt-0.5 flex justify-between gap-3 font-semibold">
                            <span data-summary="service">Belum dipilih</span>
                            <span data-summary="service-price" class="tabular-nums"></span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-white/60">Jadwal</dt>
                        <dd class="mt-0.5 font-semibold" data-summary="schedule">Belum dipilih</dd>
                    </div>
                    <div>
                        <dt class="text-white/60">Alat tambahan</dt>
                        <dd class="mt-0.5">
                            <ul class="space-y-1 font-semibold" data-summary="gear"></ul>
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 flex items-end justify-between border-t border-dashed border-white/25 pt-5">
                    <span class="text-sm text-white/60">Total</span>
                    <span class="font-display text-3xl font-semibold tabular-nums">Rp <span data-summary="total">0</span></span>
                </div>

                <x-button type="submit" size="lg" class="mt-6 w-full">Buat pesanan</x-button>
            </aside>
        </form>
    </section>

</x-public-layout>
