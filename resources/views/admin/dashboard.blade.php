
<x-layouts::app :title="__('Dashboard Admin')">

    <div class="space-y-8">

        {{-- HEADER DASHBOARD --}}
        <div class="relative overflow-hidden rounded-2xl border border-amber-500/20 bg-gradient-to-br from-zinc-900 via-zinc-950 to-black p-8 text-white shadow-xl">
            <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[30px] border-amber-400/10"></div>
            <div class="absolute -bottom-24 -left-10 h-56 w-56 rounded-full bg-amber-400/5 blur-2xl"></div>

            <div class="relative z-10">
                <p class="mb-2 text-sm font-semibold uppercase tracking-[0.25em] text-amber-400">
                    Photography Studio Management
                </p>

                <h1 class="text-3xl font-bold md:text-4xl">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-zinc-300">
                    Kelola aktivitas studio fotografi, pantau pesanan,
                    jadwal fotografer, dan perkembangan bisnis melalui dashboard ini.
                </p>

                <p class="mt-5 text-sm text-zinc-400">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>

        {{-- STATISTIK UTAMA --}}
        <div>
            <h2 class="mb-4 text-lg font-bold text-white">
                Ringkasan Statistik
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL PENGGUNA --}}
                <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg transition hover:border-amber-500/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-400">Total Pengguna</p>
                            <h3 class="mt-2 text-3xl font-bold text-amber-400">
                                {{ number_format($totalUsers) }}
                            </h3>
                        </div>

                        <div class="rounded-xl border border-zinc-700 bg-zinc-800 p-3 text-2xl">
                            👥
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-zinc-500">
                        Akun admin dan fotografer studio
                    </p>
                </div>

                {{-- FOTOGRAFER AKTIF --}}
                <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg transition hover:border-amber-500/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-400">Fotografer Aktif</p>
                            <h3 class="mt-2 text-3xl font-bold text-amber-400">
                                {{ number_format($totalPhotographers) }}
                            </h3>
                        </div>

                        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-3 text-2xl">
                            📷
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-zinc-500">
                        Fotografer dengan status aktif
                    </p>
                </div>

                {{-- PELANGGAN --}}
                <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg transition hover:border-amber-500/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-400">Pelanggan</p>
                            <h3 class="mt-2 text-3xl font-bold text-amber-400">
                                {{ number_format($totalCustomers) }}
                            </h3>
                        </div>

                        <div class="rounded-xl border border-zinc-700 bg-zinc-800 p-3 text-2xl">
                            🧑
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-zinc-500">
                        Pelanggan yang pernah memesan
                    </p>
                </div>

                {{-- TOTAL PESANAN --}}
                <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-5 shadow-lg transition hover:border-amber-500/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-400">Total Pesanan</p>
                            <h3 class="mt-2 text-3xl font-bold text-amber-400">
                                {{ number_format($totalOrders) }}
                            </h3>
                        </div>

                        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-3 text-2xl">
                            📝
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-zinc-500">
                        Seluruh pesanan pelanggan
                    </p>
                </div>

            </div>
        </div>

        {{-- RINGKASAN PESANAN --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            {{-- PESANAN --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-bold text-white">
                    Ringkasan Pesanan
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Informasi pesanan yang tercatat dalam sistem.
                </p>

                <div class="mt-6 flex items-center justify-between border-b border-zinc-700 pb-4">
                    <span class="text-sm text-zinc-300">
                        Pesanan Menunggu
                    </span>

                    <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-4 py-1.5 text-sm font-semibold text-amber-400">
                        {{ number_format($pendingOrders) }}
                    </span>
                </div>

                <div class="mt-4">
                    <p class="text-sm text-zinc-400">
                        Total Nilai Pesanan
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-amber-400">
                        Rp {{ number_format($totalOrderValue, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-zinc-500">
                        Total nilai pesanan, bukan pendapatan pembayaran terverifikasi.
                    </p>
                </div>
            </div>

            {{-- REKENING BANK --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-bold text-white">
                    Verifikasi Rekening
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Ringkasan rekening bank fotografer.
                </p>

                <div class="mt-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-zinc-300">
                            Menunggu Verifikasi
                        </p>

                        <p class="mt-2 text-3xl font-bold text-amber-400">
                            {{ number_format($pendingBankAccounts) }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4 text-3xl">
                        🏦
                    </div>
                </div>

                <a href="{{ route('admin.bank-accounts.index') }}"
                   class="mt-6 inline-flex items-center text-sm font-semibold text-amber-400 transition hover:text-amber-300">
                    Kelola Rekening Fotografer →
                </a>
            </div>

        </div>

        {{-- JADWAL PEMOTRETAN --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Jadwal Pemotretan Mendatang
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Lima jadwal terdekat fotografer.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">Fotografer</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">

                        @forelse ($upcomingSchedules as $schedule)
                            <tr class="transition hover:bg-zinc-800/70">

                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $schedule->photographer?->name ?? 'Tidak tersedia' }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $schedule->schedule_date->translatedFormat('d F Y') }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-400">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada jadwal pemotretan mendatang.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Aktivitas Admin Terbaru
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Riwayat aktivitas yang tercatat dalam Audit Log.
                </p>
            </div>

            <div class="divide-y divide-zinc-800">

                @forelse ($recentActivities as $activity)

                    <div class="flex flex-col gap-3 p-5 transition hover:bg-zinc-800/50 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex items-start gap-3">

                            <div class="rounded-lg border border-amber-500/20 bg-amber-500/10 p-3 text-lg">
                                📋
                            </div>

                            <div>
                                <p class="font-semibold text-white">
                                    {{ $activity->user?->name ?? 'Pengguna tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-sm text-zinc-300">
                                    {{ $activity->description }}
                                </p>

                                <p class="mt-1 text-xs text-zinc-500">
                                    Modul: {{ $activity->module }}
                                    · Aktivitas: {{ ucfirst($activity->action) }}
                                </p>
                            </div>

                        </div>

                        <p class="whitespace-nowrap text-xs text-zinc-500">
                            {{ $activity->created_at?->format('d/m/Y H:i') }}
                        </p>

                    </div>

                @empty

                    <div class="p-8 text-center text-sm text-zinc-500">
                        Belum ada aktivitas yang tercatat.
                    </div>

                @endforelse

            </div>

            <div class="border-t border-zinc-700 p-5">
                <a href="{{ route('admin.audit-logs.index') }}"
                   class="text-sm font-semibold text-amber-400 transition hover:text-amber-300">
                    Lihat Semua Aktivitas →
                </a>
            </div>

        </div>

    </div>

</x-layouts::app>
