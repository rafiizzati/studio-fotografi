<x-layouts::app :title="__('Riwayat Audit Log')">

    <div class="flex flex-col gap-6">

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-white">
                Riwayat Audit Log
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Pantau aktivitas dan perubahan data yang dilakukan oleh Admin.
            </p>
        </div>

        {{-- Filter --}}
        <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
            <h2 class="mb-4 text-lg font-bold text-white">
                Filter Riwayat Aktivitas
            </h2>

            <form
                action="{{ route('admin.audit-logs.index') }}"
                method="GET"
                class="grid grid-cols-1 gap-4 md:grid-cols-3"
            >

                {{-- Jenis aktivitas --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Jenis Aktivitas
                    </label>

                    <select
                        name="action"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                    >
                        <option value="" @selected(request()->query('action', '') === '')>
                            Semua Aktivitas
                        </option>

                        <option value="create" @selected(request()->query('action') === 'create')>
                            Create
                        </option>

                        <option value="update" @selected(request()->query('action') === 'update')>
                            Update
                        </option>

                        <option value="delete" @selected(request()->query('action') === 'delete')>
                            Delete
                        </option>
                    </select>
                </div>

                {{-- Modul --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Modul
                    </label>

                    <select
                        name="module"
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                    >
                        <option value="" @selected(request()->query('module', '') === '')>
                            Semua Modul
                        </option>

                        @foreach ($modules as $module)
                            <option
                                value="{{ $module }}"
                                @selected(request()->query('module') === $module)
                            >
                                {{ ucfirst(str_replace('_', ' ', $module)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400"
                    >
                        Terapkan Filter
                    </button>

                    <a
                        href="{{ route('admin.audit-logs.index') }}"
                        class="rounded-lg border border-zinc-700 px-5 py-2.5 text-sm font-medium text-zinc-300 transition hover:bg-zinc-800"
                    >
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Tabel audit log --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Daftar Riwayat Aktivitas
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Menampilkan catatan aktivitas terbaru.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Admin</th>
                            <th class="px-6 py-4">Aktivitas</th>
                            <th class="px-6 py-4">Modul</th>
                            <th class="px-6 py-4">ID Data</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4">IP Address</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Detail Perubahan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">

                        @forelse ($auditLogs as $index => $log)

                            <tr class="align-top transition hover:bg-zinc-800/70">

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $auditLogs->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $log->user?->name ?? 'User tidak ditemukan' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($log->action === 'create')
                                        <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                            Create
                                        </span>
                                    @elseif ($log->action === 'update')
                                        <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-400">
                                            Update
                                        </span>
                                    @elseif ($log->action === 'delete')
                                        <span class="rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-400">
                                            Delete
                                        </span>
                                    @else
                                        <span class="text-zinc-300">{{ ucfirst($log->action) }}</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ ucfirst(str_replace('_', ' ', $log->module)) }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $log->record_id ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    {{ $log->created_at?->format('d-m-Y H:i:s') }}
                                </td>

                                <td class="px-6 py-4">
                                    <details class="min-w-48">

                                        <summary class="cursor-pointer font-medium text-amber-400 hover:text-amber-300">
                                            Lihat Detail
                                        </summary>

                                        <div class="mt-3 space-y-3">

                                            <div>
                                                <p class="mb-1 text-xs font-semibold text-zinc-300">
                                                    Data Sebelum
                                                </p>

                                                <pre class="overflow-x-auto rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-xs text-zinc-300">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                            </div>

                                            <div>
                                                <p class="mb-1 text-xs font-semibold text-zinc-300">
                                                    Data Sesudah
                                                </p>

                                                <pre class="overflow-x-auto rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-xs text-zinc-300">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                            </div>

                                        </div>

                                    </details>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada riwayat aktivitas yang tercatat.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-zinc-700 p-4">
                {{ $auditLogs->links() }}
            </div>

        </div>

    </div>

</x-layouts::app>