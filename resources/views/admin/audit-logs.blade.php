
    <x-layouts::app :title="__('Riwayat Audit Log')">

        <div class="flex flex-col gap-6">

            {{-- Header --}}
            <div>
                <h1 class="text-2xl font-bold">
                    Riwayat Audit Log
                </h1>

                <p class="text-sm text-zinc-500">
                    Pantau aktivitas dan perubahan data yang dilakukan oleh Admin.
                </p>
            </div>

            {{-- Filter Audit Log --}}
            <div class="rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">

                <h2 class="mb-4 text-lg font-semibold">
                    Filter Riwayat Aktivitas
                </h2>

                <form
                    action="{{ route('admin.audit-logs.index') }}"
                    method="GET"
                    class="grid grid-cols-1 gap-4 md:grid-cols-3"
                >

                    {{-- Filter Jenis Aktivitas --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Jenis Aktivitas
                        </label>

                        <select
                            name="action"
                            class="w-full rounded-lg border border-zinc-300 bg-transparent p-3 dark:border-zinc-600"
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

                    {{-- Filter Modul --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Modul
                        </label>

                        <select
                            name="module"
                            class="w-full rounded-lg border border-zinc-300 bg-transparent p-3 dark:border-zinc-600"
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

                    {{-- Tombol Filter --}}
                    <div class="flex items-end gap-2">

                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('admin.audit-logs.index') }}"
                            class="rounded-lg border border-zinc-300 px-5 py-3 font-medium hover:bg-zinc-100 dark:border-zinc-600 dark:hover:bg-zinc-800"
                        >
                            Reset
                        </a>

                    </div>

                </form>
            </div>

            {{-- Tabel Audit Log --}}
            <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">

                <div class="p-4">
                    <h2 class="text-lg font-semibold">
                        Daftar Riwayat Aktivitas
                    </h2>

                    <p class="text-sm text-zinc-500">
                        Menampilkan catatan aktivitas terbaru.
                    </p>
                </div>

                <table class="w-full text-sm">

                    <thead class="bg-zinc-100 dark:bg-zinc-800">
                        <tr>
                            <th class="p-3 text-left">No.</th>
                            <th class="p-3 text-left">Admin</th>
                            <th class="p-3 text-left">Aktivitas</th>
                            <th class="p-3 text-left">Modul</th>
                            <th class="p-3 text-left">ID Data</th>
                            <th class="p-3 text-left">Deskripsi</th>
                            <th class="p-3 text-left">IP Address</th>
                            <th class="p-3 text-left">Waktu</th>
                            <th class="p-3 text-left">Detail Perubahan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($auditLogs as $index => $log)

                            <tr class="border-t border-zinc-200 dark:border-zinc-700">

                                <td class="p-3">
                                    {{ $auditLogs->firstItem() + $index }}
                                </td>

                                <td class="p-3">
                                    {{ $log->user?->name ?? 'User tidak ditemukan' }}
                                </td>

                                <td class="p-3">
                                    @if ($log->action === 'create')
                                        <span class="rounded bg-green-100 px-2 py-1 text-green-700">
                                            Create
                                        </span>
                                    @elseif ($log->action === 'update')
                                        <span class="rounded bg-blue-100 px-2 py-1 text-blue-700">
                                            Update
                                        </span>
                                    @elseif ($log->action === 'delete')
                                        <span class="rounded bg-red-100 px-2 py-1 text-red-700">
                                            Delete
                                        </span>
                                    @else
                                        {{ ucfirst($log->action) }}
                                    @endif
                                </td>

                                <td class="p-3">
                                    {{ ucfirst(str_replace('_', ' ', $log->module)) }}
                                </td>

                                <td class="p-3">
                                    {{ $log->record_id ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="p-3 whitespace-nowrap">
                                    {{ $log->created_at?->format('d-m-Y H:i:s') }}
                                </td>

                                <td class="p-3">
                                    <details class="min-w-48">

                                        <summary class="cursor-pointer font-medium text-blue-600 hover:text-blue-800">
                                            Lihat Detail
                                        </summary>

                                        <div class="mt-3 space-y-3">

                                            <div>
                                                <p class="mb-1 font-semibold">
                                                    Data Sebelum
                                                </p>

                                                <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-zinc-800">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                            </div>

                                            <div>
                                                <p class="mb-1 font-semibold">
                                                    Data Sesudah
                                                </p>

                                                <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-zinc-800">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                            </div>

                                        </div>

                                    </details>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="p-6 text-center text-zinc-500">
                                    Belum ada riwayat aktivitas yang tercatat.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{-- Pagination --}}
                <div class="border-t border-zinc-200 p-4 dark:border-zinc-700">
                    {{ $auditLogs->links() }}
                </div>

            </div>

        </div>

    </x-layouts::app>
