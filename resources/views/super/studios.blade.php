<x-layouts::app :title="__('Kelola Studio')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Kelola Studio</h1>
            <p class="mt-1 text-sm text-zinc-400">Lihat semua studio dan atur status aktifnya. Studio nonaktif tidak tampil di beranda dan admin serta fotografernya tidak bisa masuk.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">{{ session('success') }}</div>
        @endif

        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">Studio</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Alat</th>
                            <th class="px-6 py-4">Fotografer</th>
                            <th class="px-6 py-4">Pesanan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($studios as $studio)
                            <tr class="transition hover:bg-zinc-800/70">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white">{{ $studio->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $studio->city ?? 'Kota belum diisi' }} · /studio/{{ $studio->slug }}</p>
                                </td>
                                <td class="px-6 py-4 text-zinc-300">{{ $studio->services_count }}</td>
                                <td class="px-6 py-4 text-zinc-300">{{ $studio->equipment_count }}</td>
                                <td class="px-6 py-4 text-zinc-300">{{ $studio->photographers_count }}</td>
                                <td class="px-6 py-4 text-zinc-300">{{ $studio->orders_count }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $studio->isActive() ? 'bg-green-950 text-green-300' : 'bg-zinc-800 text-zinc-400' }}">
                                        {{ $studio->isActive() ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('super.studios.show', $studio) }}" class="rounded-lg bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-zinc-200 hover:bg-zinc-700">Detail</a>
                                        <form method="POST" action="{{ route('super.studios.toggle', $studio) }}"
                                              onsubmit="return confirm('{{ $studio->isActive() ? 'Nonaktifkan' : 'Aktifkan' }} studio ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $studio->isActive() ? 'bg-red-950 text-red-300 hover:bg-red-900' : 'bg-green-950 text-green-300 hover:bg-green-900' }}">
                                                {{ $studio->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center text-zinc-500">Belum ada studio.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-layouts::app>