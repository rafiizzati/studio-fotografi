<x-layouts::app :title="__('Manajemen Komisi Fotografer')">
    <div class="flex flex-col gap-6">

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-white">
                Manajemen Komisi Fotografer
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Atur persentase dan periode komisi setiap fotografer.
            </p>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-700 bg-red-950/60 p-4 text-sm text-red-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form tambah komisi --}}
        <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
            <h2 class="mb-5 text-lg font-bold text-white">
                Tambah Komisi
            </h2>

            <form action="{{ route('admin.commissions.store') }}" method="POST">
                @csrf

                <div class="grid gap-4 md:grid-cols-2">

                    {{-- Pilih fotografer --}}
                    <div>
                        <label for="photographer_id" class="mb-2 block text-sm font-medium text-zinc-300">
                            Nama Fotografer
                        </label>

                        <select
                            name="photographer_id"
                            id="photographer_id"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                        >
                            <option value="">-- Pilih Fotografer --</option>

                            @foreach ($photographers as $photographer)
                                <option
                                    value="{{ $photographer->id }}"
                                    @selected(old('photographer_id') == $photographer->id)
                                >
                                    {{ $photographer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Persentase komisi --}}
                    <div>
                        <label for="commission_rate" class="mb-2 block text-sm font-medium text-zinc-300">
                            Persentase Komisi (%)
                        </label>

                        <input
                            type="number"
                            name="commission_rate"
                            id="commission_rate"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('commission_rate') }}"
                            placeholder="Contoh: 10"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                        >
                    </div>

                    {{-- Tanggal mulai --}}
                    <div>
                        <label for="effective_from" class="mb-2 block text-sm font-medium text-zinc-300">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            value="{{ old('effective_from') }}"
                            required
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                        >
                    </div>

                    {{-- Tanggal berakhir --}}
                    <div>
                        <label for="effective_until" class="mb-2 block text-sm font-medium text-zinc-300">
                            Tanggal Berakhir
                        </label>

                        <input
                            type="date"
                            name="effective_until"
                            id="effective_until"
                            value="{{ old('effective_until') }}"
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                        >

                        <p class="mt-1 text-xs text-zinc-500">
                            Kosongkan jika komisi tidak memiliki tanggal akhir.
                        </p>
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-5 rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400"
                >
                    Simpan Komisi
                </button>
            </form>
        </div>

        {{-- Tabel daftar komisi --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">
            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Daftar Komisi Fotografer
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nama Fotografer</th>
                            <th class="px-6 py-4">Komisi</th>
                            <th class="px-6 py-4">Tanggal Mulai</th>
                            <th class="px-6 py-4">Tanggal Berakhir</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($commissions as $commission)
                            <tr class="transition hover:bg-zinc-800/70">
                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $commissions->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $commission->photographer->name }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ number_format((float) $commission->commission_rate, 2, ',', '.') }}%
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $commission->effective_from->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $commission->effective_until?->format('d-m-Y') ?? 'Tidak terbatas' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada data komisi fotografer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $commissions->links() }}
            </div>
        </div>

    </div>
</x-layouts::app>