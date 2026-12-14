<x-layouts.photographer :title="'Jadwal Saya'">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Jadwal Saya
            </h1>

            <p class="text-sm text-zinc-400">
                Kelola jadwal ketersediaan fotografi Anda.
            </p>
        </div>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-500/10 p-4 text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-500/10 p-4 text-red-400">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form tambah jadwal --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">

            <h2 class="mb-4 text-lg font-semibold text-white">
                Tambah Jadwal
            </h2>

            <form
                action="{{ route('photographer.schedules.store') }}"
                method="POST"
                class="flex flex-col gap-4"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="schedule_date"
                        value="{{ old('schedule_date') }}"
                        min="{{ now()->toDateString() }}"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                    >
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-300">
                            Jam Mulai
                        </label>

                        <input
                            type="time"
                            name="start_time"
                            value="{{ old('start_time') }}"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-300">
                            Jam Selesai
                        </label>

                        <input
                            type="time"
                            name="end_time"
                            value="{{ old('end_time') }}"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                        >
                    </div>

                </div>

                <div>
                    <button
                        type="submit"
                        class="rounded-lg bg-amber-500 px-5 py-3 font-medium text-zinc-950 transition hover:bg-amber-400"
                    >
                        Tambahkan Jadwal
                    </button>
                </div>

            </form>

        </div>

        {{-- Daftar jadwal --}}
        <div class="overflow-x-auto rounded-xl border border-zinc-800 bg-zinc-900">

            <div class="p-4">
                <h2 class="text-lg font-semibold text-white">
                    Daftar Jadwal
                </h2>
            </div>

            <table class="w-full text-left text-sm">

                <thead class="bg-zinc-800 text-zinc-300">
                    <tr>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jam Mulai</th>
                        <th class="p-3">Jam Selesai</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-zinc-300">

                    @forelse ($schedules as $schedule)

                        <tr class="border-t border-zinc-800">

                            <td class="p-3">
                                {{ $schedule->schedule_date->format('d-m-Y') }}
                            </td>

                            <td class="p-3">
                                {{ substr($schedule->start_time, 0, 5) }}
                            </td>

                            <td class="p-3">
                                {{ substr($schedule->end_time, 0, 5) }}
                            </td>

                            <td class="p-3">
                                @if ($schedule->status === 'available')
                                    <span class="rounded bg-green-500/10 px-2 py-1 text-green-400">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="rounded bg-yellow-500/10 px-2 py-1 text-yellow-400">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                <form
                                    action="{{ route('photographer.schedules.destroy', $schedule) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded-lg bg-red-500/10 px-3 py-2 text-red-400 hover:bg-red-500/20"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="p-6 text-center text-zinc-500">
                                Belum ada jadwal yang ditambahkan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="p-4">
                {{ $schedules->links() }}
            </div>

        </div>

    </div>

</x-layouts.photographer>
