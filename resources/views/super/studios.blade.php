<x-layouts::app :title="__('Profil Studio')">

    @php
        $input = 'w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20';
    @endphp

    <div class="flex max-w-3xl flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Profil Studio</h1>
            <p class="mt-1 text-sm text-zinc-400">Informasi ini tampil di beranda dan halaman studiomu.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.studio.update') }}" enctype="multipart/form-data"
              class="space-y-5 rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
            @csrf
            @method('PUT')

            {{-- Logo --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">Logo</label>

                <div class="flex items-center gap-4">
                    @if ($studio->logoUrl())
                        <img src="{{ $studio->logoUrl() }}" alt="Logo {{ $studio->name }}" class="h-16 w-16 rounded-xl object-cover">
                    @else
                        <span class="grid h-16 w-16 place-items-center rounded-xl bg-zinc-800 text-xs text-zinc-500">Belum ada</span>
                    @endif

                    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                           class="{{ $input }} file:mr-3 file:rounded-md file:border-0 file:bg-amber-500 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-zinc-950">
                </div>

                <p class="mt-1 text-xs text-zinc-500">JPG, PNG, atau WebP, maksimal 2 MB. Bentuk persegi paling pas.</p>

                @if ($studio->logo)
                    <label class="mt-2 flex items-center gap-2 text-sm text-zinc-400">
                        <input type="checkbox" name="remove_logo" value="1" class="rounded border-zinc-600 bg-zinc-800">
                        Hapus logo saat ini
                    </label>
                @endif

                @error('logo') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">Nama studio</label>
                <input name="name" value="{{ old('name', $studio->name) }}" required class="{{ $input }}">
                @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">Kota</label>
                    <input name="city" value="{{ old('city', $studio->city) }}" required class="{{ $input }}">
                    @error('city') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">WhatsApp</label>
                    <input name="whatsapp" type="tel" value="{{ old('whatsapp', $studio->whatsapp) }}" placeholder="0812-xxxx-xxxx" class="{{ $input }}">
                    @error('whatsapp') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">Deskripsi</label>
                <textarea name="description" rows="4" class="{{ $input }}">{{ old('description', $studio->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-lg bg-zinc-800 p-4 text-sm">
                <p class="text-zinc-400">Alamat halaman studio (tidak bisa diubah)</p>
                <a href="{{ route('studio.show', $studio) }}" target="_blank" rel="noopener" class="mt-1 inline-block font-semibold text-amber-400 hover:text-amber-300">
                    {{ url('/studio/' . $studio->slug) }}
                </a>
            </div>

            <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400">Simpan perubahan</button>
        </form>

    </div>

</x-layouts::app>