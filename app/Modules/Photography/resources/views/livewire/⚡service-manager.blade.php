
<?php

use App\Support\ServiceCategory;
use App\Models\PhotographyService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $services;
    public $name = '';
    public $category = '';
    public $description = '';
    public $price = '';
    public $duration_hours = 1;
    public $image;
    public $currentImage;
    public $editingId = null;

    public function mount()
    {
        $this->loadServices();
    }

    public function loadServices()
    {
        $this->services = PhotographyService::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|in:' . implode(',', ServiceCategory::ALL),
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'duration_hours' => 'required|integer|min:1',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($this->editingId) {
            $service = PhotographyService::findOrFail($this->editingId);
        } else {
            $service = new PhotographyService();
            $service->status = 'active';
        }

        $service->name = $this->name;
        $service->category = $this->category;
        $service->description = $this->description;
        $service->price = $this->price;
        $service->duration_hours = $this->duration_hours;

        if ($this->image) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }

            $service->image = $this->image->store(
                'photography-services',
                'public'
            );
        }

        $service->save();

        $message = $this->editingId
            ? 'Layanan berhasil diperbarui.'
            : 'Layanan berhasil ditambahkan.';

        $this->resetForm();
        $this->loadServices();

        session()->flash('message', $message);
    }

    public function edit($id)
    {
        $service = PhotographyService::findOrFail($id);

        $this->editingId = $service->id;
        $this->name = $service->name;
        $this->category = $service->category ?? '';
        $this->description = $service->description;
        $this->price = $service->price;
        $this->duration_hours = $service->duration_hours;
        $this->currentImage = $service->image;
        $this->image = null;
        $this->js('window.scrollTo({ top: 0, behavior: "smooth" })');
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'name',
            'category',
            'description',
            'price',
            'image',
            'currentImage',
            'editingId',
        ]);

        $this->duration_hours = 1;
        $this->resetValidation();
    }
};
?>

<div class="space-y-6">

    {{-- Pesan berhasil --}}
    @if (session()->has('message'))
        <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
            {{ session('message') }}
        </div>
    @endif

    {{-- Form layanan --}}
    <form wire:submit="save"
          class="space-y-6 rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">

        <div class="border-b border-zinc-700 pb-4">
            <h2 class="text-lg font-bold text-white">
                {{ $editingId ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Lengkapi informasi layanan fotografi di bawah ini.
            </p>
        </div>

        {{-- Nama --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Nama Layanan
            </label>

            <input
                type="text"
                wire:model="name"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                placeholder="Contoh: Foto Wedding"
            >

            @error('name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

                {{-- Kategori --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Kategori
            </label>

            <select
                wire:model="category"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
            >
                <option value="">Pilih kategori</option>
                @foreach (\App\Support\ServiceCategory::ALL as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>

            <p class="mt-1 text-xs text-zinc-500">Dipakai pelanggan untuk mencari studio berdasarkan jenis foto.</p>

            @error('category')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Deskripsi
            </label>

            <textarea
                wire:model="description"
                rows="4"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                placeholder="Jelaskan layanan fotografi..."
            ></textarea>

            @error('description')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga dan durasi --}}
        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">
                    Harga (Rp)
                </label>

                <input
                    type="number"
                    wire:model="price"
                    min="0"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                    placeholder="1500000"
                >

                @error('price')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">
                    Durasi (Jam)
                </label>

                <input
                    type="number"
                    wire:model="duration_hours"
                    min="1"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                >

                @error('duration_hours')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Foto --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Foto Layanan
            </label>

            <input
                type="file"
                wire:model="image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-sm text-zinc-300 file:mr-4 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-amber-400"
            >

            <p class="mt-2 text-xs text-zinc-500">
                Format gambar JPG, PNG, atau WebP. Maksimal 2 MB.
            </p>

            @error('image')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror

            <div wire:loading wire:target="image" class="mt-2 text-sm text-amber-400">
                Mengunggah foto...
            </div>

            @if ($image)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-medium text-zinc-300">
                        Preview Foto Baru
                    </p>

                    <img
                        src="{{ $image->temporaryUrl() }}"
                        class="h-48 w-full rounded-xl border border-zinc-700 object-cover md:w-80"
                    >
                </div>
            @elseif ($currentImage)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-medium text-zinc-300">
                        Foto Saat Ini
                    </p>

                    <img
                        src="{{ asset('storage/' . $currentImage) }}"
                        class="h-48 w-full rounded-xl border border-zinc-700 object-cover md:w-80"
                    >
                </div>
            @endif
        </div>

        {{-- Tombol --}}
        <div class="flex flex-wrap gap-3 border-t border-zinc-700 pt-5">

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-amber-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    {{ $editingId ? 'Simpan Perubahan' : 'Tambah Layanan' }}
                </span>

                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>
            </button>

            @if ($editingId)
                <button
                    type="button"
                    wire:click="cancelEdit"
                    class="rounded-lg border border-zinc-700 px-6 py-2.5 text-sm font-medium text-zinc-300 transition hover:bg-zinc-800"
                >
                    Batal
                </button>
            @endif

        </div>
    </form>

    {{-- Daftar layanan --}}
    <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-700 p-6">
            <h2 class="text-lg font-bold text-white">
                Daftar Layanan
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Daftar seluruh layanan fotografi yang tersedia.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                    <tr>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Durasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse ($services as $service)
                        <tr class="transition hover:bg-zinc-800/70">

                            <td class="px-6 py-4">
                                @if ($service->image)
                                    <img
                                        src="{{ asset('storage/' . $service->image) }}"
                                        class="h-16 w-24 rounded-lg object-cover"
                                        alt="{{ $service->name }}"
                                    >
                                @else
                                    <div class="flex h-16 w-24 items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 text-xs text-zinc-500">
                                        Belum ada foto
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-medium text-white">
                                {{ $service->name }}
                            </td>

                            <td class="px-6 py-4 text-zinc-300">
                                {{ $service->category ?? 'Belum dipilih' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                {{ $service->duration_hours }} jam
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                    {{ $service->status }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <button
                                    type="button"
                                    wire:click="edit({{ $service->id }})"
                                    class="rounded-lg border border-amber-500/20 bg-amber-500/10 px-4 py-2 text-xs font-semibold text-amber-400 transition hover:bg-amber-500/20"
                                >
                                    Edit
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-zinc-500">
                                Belum ada layanan fotografi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>