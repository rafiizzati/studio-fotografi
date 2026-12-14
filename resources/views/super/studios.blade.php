<x-layouts::app :title="__('Daftar Studio')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Daftar Studio</h1>
            <p class="mt-1 text-sm text-zinc-400">
                Kelola dan pantau seluruh studio yang terdaftar di sistem.
            </p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5">
                <p class="text-sm text-zinc-400">Total Studio</p>
                <p class="mt-2 text-2xl font-bold text-white">{{ $studios->count() }}</p>
            </div>

            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5">
                <p class="text-sm text-zinc-400">Studio Aktif</p>
                <p class="mt-2 text-2xl font-bold text-green-400">
                    {{ $studios->where('status', 'active')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5">
                <p class="text-sm text-zinc-400">Studio Nonaktif</p>
                <p class="mt-2 text-2xl font-bold text-red-400">
                    {{ $studios->where('status', 'inactive')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5">
                <p class="text-sm text-zinc-400">Total Pesanan</p>
                <p class="mt-2 text-2xl font-bold text-amber-400">
                    {{ $studios->sum('orders_count') }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900">

            <div class="border-b border-zinc-700 p-5">
                <h2 class="font-semibold text-white">Semua Studio</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Informasi studio dan jumlah data yang dimiliki.
                </p>
            </div>

            @forelse ($studios as $studio)
                <div class="flex flex-col gap-4 border-b border-zinc-800 p-5 last:border-b-0 lg:flex-row lg:items-center lg:justify-between">

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-white">
                                {{ $studio->name }}
                            </h3>

                            @if ($studio->status === 'active')
                                <span class="rounded-full bg-green-950 px-3 py-1 text-xs font-medium text-green-400">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-red-950 px-3 py-1 text-xs font-medium text-red-400">
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-sm text-zinc-400">
                            {{ $studio->city ?: 'Kota belum diisi' }}
                        </p>

                        <div class="mt-3 flex flex-wrap gap-4 text-xs text-zinc-400">
                            <span>{{ $studio->services_count }} Layanan</span>
                            <span>{{ $studio->equipment_count }} Peralatan</span>
                            <span>{{ $studio->photographers_count }} Fotografer</span>
                            <span>{{ $studio->orders_count }} Pesanan</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('super.studios.show', $studio) }}"
                           class="rounded-lg border border-zinc-600 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                            Detail
                        </a>

                        <form method="POST" action="{{ route('super.studios.toggle', $studio) }}"
                              onsubmit="return confirm('Yakin ingin {{ $studio->status === 'active' ? 'menonaktifkan' : 'mengaktifkan' }} studio ini?')">
                            @csrf
                            @method('PATCH')

                            @if ($studio->status === 'active')
                                <button type="submit"
                                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">
                                    Nonaktifkan
                                </button>
                            @else
                                <button type="submit"
                                        class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-500">
                                    Aktifkan
                                </button>
                            @endif
                        </form>
                    </div>

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="font-medium text-zinc-300">Belum ada studio terdaftar.</p>
                    <p class="mt-1 text-sm text-zinc-500">
                        Data studio akan muncul di halaman ini.
                    </p>
                </div>
            @endforelse

        </div>

    </div>

</x-layouts::app>
