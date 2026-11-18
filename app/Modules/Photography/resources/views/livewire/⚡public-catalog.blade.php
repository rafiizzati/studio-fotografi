
<?php

use App\Models\PhotographyService;
use App\Models\Equipment;
use Livewire\Component;

new class extends Component
{
    public $services;
    public $equipment;

    public function mount()
    {
        $this->services = PhotographyService::where('status', 'active')->get();
        $this->equipment = Equipment::where('stock', '>', 0)->get();
    }
};
?>

<div class="space-y-16">

    <!-- Judul Katalog -->
    <div class="text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#a4864f]">
            Katalog Studio
        </p>

        <h2 class="mt-3 text-3xl font-bold text-[#493d30] md:text-4xl">
            Temukan Layanan Kami
        </h2>

        <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-[#817568]">
            Pilih layanan fotografi dan peralatan terbaik sesuai kebutuhan Anda.
        </p>
    </div>

    <!-- Layanan Fotografi -->
    <section>
        <div class="mb-7 flex items-center justify-between border-b border-[#e8dfd1] pb-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#a4864f]">
                    Photography Service
                </p>
                <h2 class="mt-1 text-2xl font-bold text-[#493d30]">
                    Layanan Fotografi
                </h2>
            </div>

            <span class="rounded-full bg-[#f0e8d9] px-4 py-2 text-sm font-semibold text-[#947440]">
                {{ $services->count() }} Layanan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $s)
                <article class="overflow-hidden rounded-2xl border border-[#eee5d8] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                    <!-- Foto Layanan -->
                    @if($s->image)
                        <img
                            src="{{ asset('storage/' . $s->image) }}"
                            alt="{{ $s->name }}"
                            class="h-52 w-full object-cover"
                        >
                    @else
                        <div class="flex h-52 items-center justify-center bg-[#f5efe4]">
                            <div class="text-center">
                                <span class="text-5xl text-[#a4864f]">📷</span>
                                <p class="mt-3 text-sm text-[#a4864f]">
                                    Foto belum tersedia
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-[#493d30]">
                            {{ $s->name }}
                        </h3>

                        <p class="mt-3 min-h-16 text-sm leading-relaxed text-[#817568]">
                            {{ $s->description }}
                        </p>

                        <div class="mt-6 border-t border-[#eee5d8] pt-5">
                            <p class="text-xs font-medium uppercase tracking-wider text-[#a4864f]">
                                Harga layanan
                            </p>

                            <p class="mt-1 text-2xl font-bold text-[#947440]">
                                Rp {{ number_format($s->price, 0, ',', '.') }}
                            </p>

                            <p class="mt-2 text-sm text-[#817568]">
                                Durasi {{ $s->duration_hours }} jam
                            </p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#d8cbb7] bg-white p-10 text-center">
                    <p class="text-[#817568]">
                        Belum ada layanan fotografi aktif.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Peralatan Fotografi -->
    <section>
        <div class="mb-7 flex items-center justify-between border-b border-[#e8dfd1] pb-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#a4864f]">
                    Photography Equipment
                </p>
                <h2 class="mt-1 text-2xl font-bold text-[#493d30]">
                    Peralatan Fotografi
                </h2>
            </div>

            <span class="rounded-full bg-[#f0e8d9] px-4 py-2 text-sm font-semibold text-[#947440]">
                {{ $equipment->count() }} Peralatan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($equipment as $e)
                <article class="overflow-hidden rounded-2xl border border-[#eee5d8] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                    <!-- Foto Peralatan -->
                    @if($e->image)
                        <img
                            src="{{ asset('storage/' . $e->image) }}"
                            alt="{{ $e->name }}"
                            class="h-52 w-full object-cover"
                        >
                    @else
                        <div class="flex h-52 items-center justify-center bg-[#f5efe4]">
                            <div class="text-center">
                                <span class="text-5xl">🎥</span>
                                <p class="mt-3 text-sm text-[#a4864f]">
                                    Foto belum tersedia
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-[#493d30]">
                            {{ $e->name }}
                        </h3>

                        <p class="mt-3 min-h-16 text-sm leading-relaxed text-[#817568]">
                            {{ $e->brand }} - {{ $e->specification }}
                        </p>

                        <div class="mt-6 border-t border-[#eee5d8] pt-5">
                            <p class="text-xs font-medium uppercase tracking-wider text-[#a4864f]">
                                Harga sewa
                            </p>

                            <p class="mt-1 text-2xl font-bold text-[#947440]">
                                Rp {{ number_format($e->rental_price_per_day, 0, ',', '.') }}
                            </p>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-sm text-[#817568]">
                                    Biaya per hari
                                </span>

                                <span class="rounded-full bg-[#edf4e9] px-3 py-1 text-xs font-semibold text-[#587449]">
                                    Stok: {{ $e->stock }}
                                </span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#d8cbb7] bg-white p-10 text-center">
                    <p class="text-[#817568]">
                        Belum ada peralatan yang tersedia.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

</div>
