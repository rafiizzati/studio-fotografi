
<x-layouts::app :title="__('Manajemen Komisi Fotografer')">
    <div class="flex flex-col gap-6">

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Manajemen Komisi Fotografer
            </h1>

            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                Atur persentase dan periode komisi setiap fotografer.
            </p>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-sm text-green-800 dark:bg-green-900/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-4 text-sm text-red-800 dark:bg-red-900/30 dark:text-red-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form tambah komisi --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <h2 class="mb-5 text-lg font-semibold text-zinc-900 dark:text-white">
                Tambah Komisi
            </h2>

            <form action="{{ route('admin.commissions.store') }}" method="POST">
                @csrf

                <div class="grid gap-4 md:grid-cols-2">

                    {{-- Pilih fotografer --}}
                    <div>
                        <label for="photographer_id" class="mb-2 block text-sm font-medium">
                            Nama Fotografer
                        </label>

                        <select
                            name="photographer_id"
                            id="photographer_id"
                            required
                            class="w-full rounded-lg border border-zinc-300 bg-white p-2.5 text-sm dark:border-zinc-600 dark:bg-zinc-800"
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
                        <label for="commission_rate" class="mb-2 block text-sm font-medium">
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
                            class="w-full rounded-lg border border-zinc-300 bg-white p-2.5 text-sm dark:border-zinc-600 dark:bg-zinc-800"
                        >
                    </div>

                    {{-- Tanggal mulai --}}
                    <div>
                        <label for="effective_from" class="mb-2 block text-sm font-medium">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            value="{{ old('effective_from') }}"
                            required
                            class="w-full rounded-lg border border-zinc-300 bg-white p-2.5 text-sm dark:border-zinc-600 dark:bg-zinc-800"
                        >
                    </div>

                    {{-- Tanggal berakhir --}}
                    <div>
                        <label for="effective_until" class="mb-2 block text-sm font-medium">
                            Tanggal Berakhir
                        </label>

                        <input
                            type="date"
                            name="effective_until"
                            id="effective_until"
                            value="{{ old('effective_until') }}"
                            class="w-full rounded-lg border border-zinc-300 bg-white p-2.5 text-sm dark:border-zinc-600 dark:bg-zinc-800"
                        >

                        <p class="mt-1 text-xs text-zinc-500">
                            Kosongkan jika komisi tidak memiliki tanggal akhir.
                        </p>
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-5 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                >
                    Simpan Komisi
                </button>
            </form>
        </div>

        {{-- Tabel daftar komisi --}}
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 p-6 dark:border-zinc-700">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                    Daftar Komisi Fotografer
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                        <tr>
                            <th class="px-6 py-3">No.</th>
                            <th class="px-6 py-3">Nama Fotografer</th>
                            <th class="px-6 py-3">Komisi</th>
                            <th class="px-6 py-3">Tanggal Mulai</th>
                            <th class="px-6 py-3">Tanggal Berakhir</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($commissions as $commission)
                            <tr>
                                <td class="px-6 py-4">
                                    {{ $commissions->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4 font-medium">
                                    {{ $commission->photographer->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ number_format((float) $commission->commission_rate, 2, ',', '.') }}%
                                </td>

                                <td class="px-6 py-4">
                                    {{ $commission->effective_from->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $commission->effective_until?->format('d-m-Y') ?? 'Tidak terbatas' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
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
