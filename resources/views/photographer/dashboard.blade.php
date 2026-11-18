
<x-layouts.photographer :title="'Dashboard Fotografer'">

    {{-- Header Dashboard --}}
    <div class="mb-8">
        <p class="text-sm font-semibold tracking-widest text-amber-400">
            PORTAL FOTOGRAFER
        </p>

        <h1 class="mt-2 text-3xl font-bold text-white">
            Halo, {{ $photographer->name }}!
        </h1>

        <p class="mt-2 text-sm text-zinc-400">
            Selamat datang di dashboard fotografer Studio Fotografi.
        </p>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

        {{-- Jadwal Mendatang --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">
            <p class="text-sm text-zinc-400">Jadwal Mendatang</p>

            <h2 class="mt-4 text-3xl font-bold text-amber-400">
                {{ $totalUpcomingSchedules }}
            </h2>

            <p class="mt-2 text-xs text-zinc-500">
                Total jadwal yang akan datang
            </p>
        </div>

        {{-- Komisi --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">
            <p class="text-sm text-zinc-400">Komisi Saat Ini</p>

            <h2 class="mt-4 text-3xl font-bold text-amber-400">
                @if ($currentCommission)
                    {{ number_format((float) $currentCommission->commission_rate, 2, ',', '.') }}%
                @else
                    -
                @endif
            </h2>

            <p class="mt-2 text-xs text-zinc-500">
                {{ $currentCommission ? 'Persentase komisi yang berlaku' : 'Belum ada komisi yang ditetapkan' }}
            </p>
        </div>

        {{-- Status Rekening --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">
            <p class="text-sm text-zinc-400">Status Rekening Bank</p>

            <h2 class="mt-4 text-xl font-bold text-amber-400">
                @if ($bankAccount)
                    {{ ucfirst($bankAccount->verification_status) }}
                @else
                    Belum Terdaftar
                @endif
            </h2>

            <p class="mt-2 text-xs text-zinc-500">
                Status verifikasi rekening fotografer
            </p>
        </div>

    </div>

    {{-- Jadwal Pemotretan --}}
    <div class="mt-8 overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-6 py-5">
            <h2 class="text-lg font-bold text-white">
                Jadwal Pemotretan Mendatang
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Daftar jadwal pemotretan yang telah ditentukan.
            </p>
        </div>

        <div class="overflow-x-auto">

            @if ($upcomingSchedules->isNotEmpty())

                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800/70 text-xs uppercase text-zinc-400">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jam Mulai</th>
                            <th class="px-6 py-4">Jam Selesai</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800 text-zinc-300">
                        @foreach ($upcomingSchedules as $schedule)
                            <tr class="transition hover:bg-zinc-800/50">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium text-white">
                                    {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $schedule->start_time }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $schedule->end_time }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-400">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="px-6 py-12 text-center">
                    <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-zinc-800">
                        <span class="text-xl text-amber-400">!</span>
                    </div>

                    <p class="font-medium text-zinc-300">
                        Belum Ada Jadwal Pemotretan
                    </p>

                    <p class="mt-2 text-sm text-zinc-500">
                        Jadwal pemotretan yang akan datang akan ditampilkan di sini.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- Informasi Rekening Bank --}}
    <div class="mt-8 rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">

        <h2 class="text-lg font-bold text-white">
            Informasi Rekening Bank
        </h2>

        <p class="mt-1 text-sm text-zinc-400">
            Informasi rekening bank yang terdaftar.
        </p>

        @if ($bankAccount)

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="rounded-lg bg-zinc-800/60 p-4">
                    <p class="text-xs text-zinc-500">Nama Bank</p>
                    <p class="mt-2 font-medium text-white">
                        {{ $bankAccount->bank_name }}
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-800/60 p-4">
                    <p class="text-xs text-zinc-500">Nama Pemilik Rekening</p>
                    <p class="mt-2 font-medium text-white">
                        {{ $bankAccount->account_holder }}
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-800/60 p-4 sm:col-span-2">
                    <p class="text-xs text-zinc-500">Status Verifikasi</p>
                    <p class="mt-2 font-medium text-amber-400">
                        {{ ucfirst($bankAccount->verification_status) }}
                    </p>
                </div>

            </div>

        @else

            <div class="mt-6 rounded-lg border border-dashed border-zinc-700 p-8 text-center">
                <p class="font-medium text-zinc-300">
                    Rekening Bank Belum Terdaftar
                </p>

                <p class="mt-2 text-sm text-zinc-500">
                    Silakan daftarkan rekening bank melalui menu Rekening Bank Saya.
                </p>
            </div>

        @endif

    </div>

</x-layouts.photographer>
