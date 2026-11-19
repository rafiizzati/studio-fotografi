<x-layouts::app :title="__('Manajemen Fotografer')">

    <div class="flex flex-col gap-6">

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-white">
                Manajemen Fotografer
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Kelola data dan status akun fotografer studio.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-700 bg-red-950/60 p-4 text-sm font-medium text-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form tambah fotografer --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Tambah Fotografer
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Tambahkan akun fotografer baru ke studio.
                </p>
            </div>

            <div class="p-6">
                <form
                    action="{{ route('admin.photographers.store') }}"
                    method="POST"
                    class="grid grid-cols-1 gap-5 md:grid-cols-3"
                >
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-300">
                            Nama Fotografer
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                            placeholder="Masukkan nama fotografer"
                            required
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-zinc-300">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                            placeholder="contoh@email.com"
                            required
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400"
                        >
                            + Tambah Fotografer
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Daftar fotografer --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="flex flex-col gap-2 border-b border-zinc-700 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Fotografer
                    </h2>

                    <p class="mt-1 text-sm text-zinc-400">
                        Informasi akun dan status fotografer studio.
                    </p>
                </div>

                <span class="text-sm font-medium text-zinc-400">
                    Total: {{ $photographers->total() }} fotografer
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">

                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">

                        @forelse ($photographers as $index => $photographer)

                            <tr class="transition hover:bg-zinc-800/70">

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    {{ $photographers->firstItem() + $index }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-white">
                                    {{ $photographer->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    {{ $photographer->email }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($photographer->status === 'active')
                                        <span class="inline-flex items-center rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                            <span class="mr-2 h-1.5 w-1.5 rounded-full bg-green-400"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-400">
                                            <span class="mr-2 h-1.5 w-1.5 rounded-full bg-red-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-2">

                                        {{-- Tombol aktif/nonaktif --}}
                                        <form
                                            action="{{ route('admin.photographers.update', $photographer) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="name" value="{{ $photographer->name }}">
                                            <input type="hidden" name="email" value="{{ $photographer->email }}">
                                            <input
                                                type="hidden"
                                                name="status"
                                                value="{{ $photographer->status === 'active' ? 'inactive' : 'active' }}"
                                            >

                                            <button
                                                type="submit"
                                                class="rounded-lg px-3 py-2 text-xs font-semibold text-white transition {{ $photographer->status === 'active' ? 'bg-red-600 hover:bg-red-500' : 'bg-green-600 hover:bg-green-500' }}"
                                            >
                                                {{ $photographer->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        {{-- Tombol hapus --}}
                                        <form
                                            action="{{ route('admin.photographers.destroy', $photographer) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus fotografer {{ $photographer->name }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-zinc-600 bg-zinc-800 px-3 py-2 text-xs font-semibold text-zinc-200 transition hover:bg-zinc-700"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="font-medium text-zinc-300">
                                        Belum ada data fotografer.
                                    </p>

                                    <p class="mt-1 text-sm text-zinc-500">
                                        Silakan tambahkan fotografer melalui formulir di atas.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-zinc-700 p-4">
                {{ $photographers->links() }}
            </div>

        </div>

    </div>

</x-layouts::app>