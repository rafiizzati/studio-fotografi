
<?php

use App\Models\PhotographyService;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $services;
    public $name = '';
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

<div class="space-y-8">

    <!-- Judul Halaman -->
    <div>
        <h2 class="text-2xl font-bold text-[#493d30]">
            Kelola Layanan Fotografi
        </h2>

        <p class="mt-2 text-sm text-[#817568]">
            Tambahkan dan kelola informasi serta foto layanan fotografi.
        </p>
    </div>

    <!-- Pesan Berhasil -->
    @if (session()->has('message'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('message') }}
        </div>
    @endif

    <!-- Form Layanan -->
    <form wire:submit="save"
          class="space-y-6 rounded-2xl border border-[#eee5d8] bg-white p-6 shadow-sm">

        <div class="border-b border-[#eee5d8] pb-4">
            <h3 class="text-lg font-bold text-[#493d30]">
                {{ $editingId ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
            </h3>

            <p class="mt-1 text-sm text-[#817568]">
                Lengkapi informasi layanan fotografi di bawah ini.
            </p>
        </div>

        <!-- Nama Layanan -->
        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Nama Layanan
            </label>

            <input
                type="text"
                wire:model="name"
                class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] placeholder:text-[#a99b89] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                placeholder="Contoh: Foto Wedding"
            >

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Deskripsi
            </label>

            <textarea
                wire:model="description"
                rows="4"
                class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] placeholder:text-[#a99b89] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                placeholder="Jelaskan layanan fotografi..."
            ></textarea>

            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Harga dan Durasi -->
        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                    Harga (Rp)
                </label>

                <input
                    type="number"
                    wire:model="price"
                    min="0"
                    class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] placeholder:text-[#a99b89] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                    placeholder="1500000"
                >

                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                    Durasi (Jam)
                </label>

                <input
                    type="number"
                    wire:model="duration_hours"
                    min="1"
                    class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                >

                @error('duration_hours')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Upload Foto -->
        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Foto Layanan
            </label>

            <input
                type="file"
                wire:model="image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-lg border border-[#e5dac9] bg-[#faf8f3] p-3 text-sm text-[#493d30] file:mr-4 file:rounded-lg file:border-0 file:bg-[#a4864f] file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-[#896b39]"
            >

            <p class="mt-2 text-xs text-[#817568]">
                Format gambar JPG, PNG, atau WebP. Maksimal 2 MB.
            </p>

            @error('image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <!-- Loading Upload -->
            <div wire:loading wire:target="image"
                 class="mt-2 text-sm text-[#a4864f]">
                Mengunggah foto...
            </div>

            <!-- Preview Foto Baru -->
            @if ($image)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-semibold text-[#493d30]">
                        Preview Foto Baru
                    </p>

                    <img
                        src="{{ $image->temporaryUrl() }}"
                        class="h-48 w-full rounded-xl border border-[#eee5d8] object-cover md:w-80"
                    >
                </div>

            <!-- Foto Saat Ini -->
            @elseif ($currentImage)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-semibold text-[#493d30]">
                        Foto Saat Ini
                    </p>

                    <img
                        src="{{ asset('storage/' . $currentImage) }}"
                        class="h-48 w-full rounded-xl border border-[#eee5d8] object-cover md:w-80"
                    >
                </div>
            @endif
        </div>

        <!-- Tombol -->
        <div class="flex flex-wrap gap-3 border-t border-[#eee5d8] pt-5">

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-[#a4864f] px-6 py-3 font-semibold text-white transition hover:bg-[#896b39] disabled:opacity-50"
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
                    class="rounded-lg border border-[#d8cbb7] bg-white px-6 py-3 font-semibold text-[#6f6253] transition hover:bg-[#faf8f3]"
                >
                    Batal
                </button>
            @endif

        </div>
    </form>

    <!-- Daftar Layanan -->
    <div class="overflow-hidden rounded-2xl border border-[#eee5d8] bg-white shadow-sm">

        <div class="border-b border-[#eee5d8] bg-[#faf8f3] p-5">
            <h3 class="text-lg font-bold text-[#493d30]">
                Daftar Layanan
            </h3>

            <p class="mt-1 text-sm text-[#817568]">
                Daftar seluruh layanan fotografi yang tersedia.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#f5efe4] text-[#6f6253]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Foto</th>
                        <th class="px-5 py-4 font-semibold">Nama</th>
                        <th class="px-5 py-4 font-semibold">Harga</th>
                        <th class="px-5 py-4 font-semibold">Durasi</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-[#493d30]">

                    @forelse ($services as $service)
                        <tr class="border-t border-[#eee5d8] transition hover:bg-[#faf8f3]">

                            <!-- Foto -->
                            <td class="px-5 py-4">
                                @if ($service->image)
                                    <img
                                        src="{{ asset('storage/' . $service->image) }}"
                                        class="h-16 w-24 rounded-lg object-cover"
                                        alt="{{ $service->name }}"
                                    >
                                @else
                                    <div class="flex h-16 w-24 items-center justify-center rounded-lg bg-[#f5efe4] text-xs text-[#a4864f]">
                                        Belum ada foto
                                    </div>
                                @endif
                            </td>

                            <!-- Nama -->
                            <td class="px-5 py-4 font-semibold">
                                {{ $service->name }}
                            </td>

                            <!-- Harga -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($service->price, 0, ',', '.') }}
                            </td>

                            <!-- Durasi -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $service->duration_hours }} jam
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    {{ $service->status }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4">
                                <button
                                    type="button"
                                    wire:click="edit({{ $service->id }})"
                                    class="rounded-lg bg-[#f0e8d9] px-4 py-2 font-semibold text-[#947440] transition hover:bg-[#e8dcc8]"
                                >
                                    Edit
                                </button>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-[#817568]">
                                Belum ada layanan fotografi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>
