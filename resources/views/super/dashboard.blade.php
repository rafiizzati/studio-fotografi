<x-layouts::app :title="__('Dashboard Super Admin')">

    <div class="space-y-8">

        {{-- Header --}}
        <div class="relative overflow-hidden rounded-2xl border border-amber-500/20 bg-gradient-to-br from-zinc-900 via-zinc-950 to-black p-8 text-white shadow-xl">
            <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[30px] border-amber-400/10"></div>

            <div class="relative z-10">
                <p class="mb-2 text-sm font-semibold uppercase tracking-[0.25em] text-amber-400">
                    Super Admin
                </p>

                <h1 class="text-3xl font-bold md:text-4xl">
                    Seluruh studio dalam satu tempat
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-zinc-300">
                    Pantau semua studio yang bergabung, aktivitas pengguna,
                    pengajuan studio, dan pesanan dari seluruh studio.
                </p>
            </div>
        </div>

        {{-- Statistik Studio dan Pesanan --}}
        <div>
            <h2 class="mb-4 text-lg font-semibold text-white">Ringkasan Studio dan Pesanan</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Total Studio', number_format($stats['studios']), 'Studio terdaftar'],
                    ['Studio Aktif', number_format($stats['active']), 'Bisa menerima pesanan'],
                    ['Studio Nonaktif', number_format($stats['inactive']), 'Studio dinonaktifkan'],
                    ['Total Pesanan', number_format($stats['orders']), 'Dari seluruh studio'],
                ] as [$label, $value, $hint])
                    <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg">
                        <p class="text-sm text-zinc-400">{{ $label }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-amber-400">{{ $value }}</h3>
                        <p class="mt-3 text-xs text-zinc-500">{{ $hint }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Statistik Pengguna dan Pengajuan --}}
        <div>
            <h2 class="mb-4 text-lg font-semibold text-white">Ringkasan Pengguna dan Pengajuan</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ([
                    ['Total Admin', number_format($stats['admins']), 'Admin seluruh studio'],
                    ['Total Fotografer', number_format($stats['photographers']), 'Fotografer seluruh studio'],
                    ['Pengajuan Menunggu', number_format($stats['pending_applications']), 'Menunggu pemeriksaan Super Admin'],
                ] as [$label, $value, $hint])
                    <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg">
                        <p class="text-sm text-zinc-400">{{ $label }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-amber-400">{{ $value }}</h3>
                        <p class="mt-3 text-xs text-zinc-500">{{ $hint }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Nilai Pesanan --}}
        <div class="rounded-xl border border-amber-500/20 bg-zinc-900 p-5 shadow-lg">
            <p class="text-sm text-zinc-400">Total Nilai Pesanan</p>
            <h3 class="mt-2 text-3xl font-bold text-amber-400">
                Rp {{ number_format($stats['value'], 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-xs text-zinc-500">
                Nilai keseluruhan pesanan, bukan pendapatan terverifikasi.
            </p>
        </div>

        {{-- Tabel Studio --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">
            <div class="flex items-center justify-between border-b border-zinc-800 px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-white">Ringkasan Studio</h2>
                    <p class="text-sm text-zinc-400">Data tiap studio, hanya untuk dilihat.</p>
                </div>

                <a href="{{ route('super.studios.index') }}"
                    class="text-sm font-semibold text-amber-400 hover:text-amber-300">
                    Kelola studio
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">Studio</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Alat</th>
                            <th class="px-6 py-4">Fotografer</th>
                            <th class="px-6 py-4">Pesanan</th>
                            <th class="px-6 py-4">Nilai</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($studios as $studio)
                            <tr class="transition hover:bg-zinc-800/70">
                                <td class="px-6 py-4">
                                    <a href="{{ route('super.studios.show', $studio) }}"
                                        class="font-medium text-white hover:text-amber-300">
                                        {{ $studio->name }}
                                    </a>

                                    <p class="text-xs text-zinc-500">
                                        {{ $studio->city ?? 'Kota belum diisi' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $studio->services_count }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $studio->equipment_count }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $studio->photographers_count }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $studio->orders_count }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    Rp {{ number_format($studio->orders_sum_total_amount ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $studio->isActive() ? 'bg-green-950 text-green-300' : 'bg-zinc-800 text-zinc-400' }}">
                                        {{ $studio->isActive() ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada studio.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-semibold text-white">Pesanan Terbaru</h2>
                <p class="text-sm text-zinc-400">
                    Delapan pesanan terakhir dari semua studio.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">No. Pesanan</th>
                            <th class="px-6 py-4">Studio</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $order->order_number }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $order->studio?->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $order->customer?->name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $order->status }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-layouts::app>
