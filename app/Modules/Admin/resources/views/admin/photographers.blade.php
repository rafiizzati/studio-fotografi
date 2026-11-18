
<x-layouts.admin title="Manajemen Fotografer">

    {{-- Header halaman --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">
            Manajemen Fotografer
        </h1>

        <p class="mt-2 text-sm text-gray-400">
            Kelola data dan status akun fotografer studio.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-700 bg-red-950/60 p-4 text-sm font-medium text-red-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form tambah fotografer --}}
    <div class="mb-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg">

        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-lg font-bold text-gray-900">
                Tambah Fotografer
            </h2>

            <p class="mt-1 text-sm text-gray-500">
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
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Fotografer
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition focus:border-[#b89555] focus:ring-2 focus:ring-[#b89555]/20"
                        placeholder="Masukkan nama fotografer"
                        required
                    >

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition focus:border-[#b89555] focus:ring-2 focus:ring-[#b89555]/20"
                        placeholder="contoh@email.com"
                        required
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-[#b89555] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#9f7c3e] focus:outline-none focus:ring-2 focus:ring-[#b89555] focus:ring-offset-2"
                    >
                        + Tambah Fotografer
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Daftar fotografer --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg">

        <div class="flex flex-col gap-2 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Daftar Fotografer
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi akun dan status fotografer studio.
                </p>
            </div>

            <span class="text-sm font-medium text-gray-500">
                Total: {{ $photographers->total() }} fotografer
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">

                <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-bold">No.</th>
                        <th class="px-6 py-4 font-bold">Nama</th>
                        <th class="px-6 py-4 font-bold">Email</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 text-gray-700">

                    @forelse ($photographers as $index => $photographer)

                        <tr class="transition hover:bg-gray-50">

                            <td class="whitespace-nowrap px-6 py-5 text-gray-500">
                                {{ $photographers->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-5 font-semibold text-gray-900">
                                {{ $photographer->name }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-5 text-gray-600">
                                {{ $photographer->email }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-5">
                                @if ($photographer->status === 'active')
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        <span class="mr-2 h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        <span class="mr-2 h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-5">
                                <div class="flex items-center gap-2">

                                    {{-- Tombol aktif/nonaktif --}}
                                    <form
                                        action="{{ route('admin.photographers.update', $photographer) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="name"
                                            value="{{ $photographer->name }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="email"
                                            value="{{ $photographer->email }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="{{ $photographer->status === 'active' ? 'inactive' : 'active' }}"
                                        >

                                        <button
                                            type="submit"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-white transition {{ $photographer->status === 'active' ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}"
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
                                            class="rounded-lg bg-gray-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-gray-900"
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
                                <p class="font-medium text-gray-700">
                                    Belum ada data fotografer.
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Silakan tambahkan fotografer melalui formulir di atas.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="border-t border-gray-200 bg-white px-6 py-4">
            {{ $photographers->links() }}
        </div>

    </div>

</x-layouts.admin>
