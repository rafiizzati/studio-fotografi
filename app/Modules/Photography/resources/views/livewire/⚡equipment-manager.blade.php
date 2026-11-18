
<?php

use App\Models\Equipment;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $equipments;
    public $name = '';
    public $brand = '';
    public $specification = '';
    public $rental_price_per_day = '';
    public $stock = 1;
    public $condition = 'good';
    public $image;
    public $currentImage;
    public $editingId = null;

    public function mount()
    {
        $this->loadEquipments();
    }

    public function loadEquipments()
    {
        $this->equipments = Equipment::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:150',
            'brand' => 'required|string|max:100',
            'specification' => 'nullable|string',
            'rental_price_per_day' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:good,fair,damaged',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($this->editingId) {
            $equipment = Equipment::findOrFail($this->editingId);
        } else {
            $equipment = new Equipment();
        }

        $equipment->name = $this->name;
        $equipment->brand = $this->brand;
        $equipment->specification = $this->specification;
        $equipment->rental_price_per_day = $this->rental_price_per_day;
        $equipment->stock = $this->stock;
        $equipment->condition = $this->condition;

        if ($this->image) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }

            $equipment->image = $this->image->store(
                'equipment',
                'public'
            );
        }

        $equipment->save();

        $message = $this->editingId
            ? 'Peralatan berhasil diperbarui.'
            : 'Peralatan berhasil ditambahkan.';

        $this->resetForm();
        $this->loadEquipments();

        session()->flash('message', $message);
    }

    public function edit($id)
    {
        $equipment = Equipment::findOrFail($id);

        $this->editingId = $equipment->id;
        $this->name = $equipment->name;
        $this->brand = $equipment->brand;
        $this->specification = $equipment->specification;
        $this->rental_price_per_day = $equipment->rental_price_per_day;
        $this->stock = $equipment->stock;
        $this->condition = $equipment->condition;
        $this->currentImage = $equipment->image;
        $this->image = null;
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'name',
            'brand',
            'specification',
            'rental_price_per_day',
            'image',
            'currentImage',
            'editingId',
        ]);

        $this->stock = 1;
        $this->condition = 'good';

        $this->resetValidation();
    }
};
?>

<div class="space-y-8">

    <div>
        <h2 class="text-2xl font-bold text-[#493d30]">
            Kelola Peralatan Fotografi
        </h2>

        <p class="mt-2 text-sm text-[#817568]">
            Tambahkan dan kelola informasi, stok, harga sewa, serta foto peralatan.
        </p>
    </div>

    @if (session()->has('message'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="save"
          class="space-y-6 rounded-2xl border border-[#eee5d8] bg-white p-6 shadow-sm">

        <div class="border-b border-[#eee5d8] pb-4">
            <h3 class="text-lg font-bold text-[#493d30]">
                {{ $editingId ? 'Edit Peralatan' : 'Tambah Peralatan Baru' }}
            </h3>

            <p class="mt-1 text-sm text-[#817568]">
                Lengkapi informasi peralatan fotografi di bawah ini.
            </p>
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Nama Peralatan
            </label>

            <input type="text"
                   wire:model="name"
                   class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                   placeholder="Contoh: Canon EOS R6">

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Merek
            </label>

            <input type="text"
                   wire:model="brand"
                   class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                   placeholder="Contoh: Canon">

            @error('brand')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Spesifikasi
            </label>

            <textarea wire:model="specification"
                      rows="4"
                      class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                      placeholder="Jelaskan spesifikasi peralatan..."></textarea>

            @error('specification')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                    Harga Sewa per Hari (Rp)
                </label>

                <input type="number"
                       wire:model="rental_price_per_day"
                       min="0"
                       class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20"
                       placeholder="150000">

                @error('rental_price_per_day')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                    Jumlah Stok
                </label>

                <input type="number"
                       wire:model="stock"
                       min="0"
                       class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20">

                @error('stock')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Kondisi Peralatan
            </label>

            <select wire:model="condition"
                    class="w-full rounded-lg border border-[#e5dac9] bg-white px-4 py-3 text-[#493d30] focus:border-[#a4864f] focus:outline-none focus:ring-2 focus:ring-[#a4864f]/20">

                <option value="good">Baik</option>
                <option value="fair">Cukup Baik</option>
                <option value="damaged">Rusak</option>

            </select>

            @error('condition')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-[#493d30]">
                Foto Peralatan
            </label>

            <input type="file"
                   wire:model="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-lg border border-[#e5dac9] bg-[#faf8f3] p-3 text-sm text-[#493d30] file:mr-4 file:rounded-lg file:border-0 file:bg-[#a4864f] file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-[#896b39]">

            <p class="mt-2 text-xs text-[#817568]">
                Format JPG, PNG, atau WebP. Maksimal 2 MB.
            </p>

            @error('image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div wire:loading wire:target="image"
                 class="mt-2 text-sm text-[#a4864f]">
                Mengunggah foto...
            </div>

            @if ($image)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-semibold text-[#493d30]">
                        Preview Foto Baru
                    </p>

                    <img src="{{ $image->temporaryUrl() }}"
                         class="h-48 w-full rounded-xl border border-[#eee5d8] object-cover md:w-80">
                </div>
            @elseif ($currentImage)
                <div class="mt-4">
                    <p class="mb-2 text-sm font-semibold text-[#493d30]">
                        Foto Saat Ini
                    </p>

                    <img src="{{ asset('storage/' . $currentImage) }}"
                         class="h-48 w-full rounded-xl border border-[#eee5d8] object-cover md:w-80">
                </div>
            @endif
        </div>

        <div class="flex flex-wrap gap-3 border-t border-[#eee5d8] pt-5">

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="rounded-lg bg-[#a4864f] px-6 py-3 font-semibold text-white transition hover:bg-[#896b39] disabled:opacity-50">

                <span wire:loading.remove wire:target="save">
                    {{ $editingId ? 'Simpan Perubahan' : 'Tambah Peralatan' }}
                </span>

                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>
            </button>

            @if ($editingId)
                <button type="button"
                        wire:click="cancelEdit"
                        class="rounded-lg border border-[#d8cbb7] bg-white px-6 py-3 font-semibold text-[#6f6253] transition hover:bg-[#faf8f3]">
                    Batal
                </button>
            @endif

        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-[#eee5d8] bg-white shadow-sm">

        <div class="border-b border-[#eee5d8] bg-[#faf8f3] p-5">
            <h3 class="text-lg font-bold text-[#493d30]">
                Daftar Peralatan
            </h3>

            <p class="mt-1 text-sm text-[#817568]">
                Daftar seluruh peralatan fotografi yang tersedia.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#f5efe4] text-[#6f6253]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Foto</th>
                        <th class="px-5 py-4 font-semibold">Nama</th>
                        <th class="px-5 py-4 font-semibold">Merek</th>
                        <th class="px-5 py-4 font-semibold">Harga Sewa</th>
                        <th class="px-5 py-4 font-semibold">Stok</th>
                        <th class="px-5 py-4 font-semibold">Kondisi</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-[#493d30]">

                    @forelse ($equipments as $equipment)
                        <tr class="border-t border-[#eee5d8] transition hover:bg-[#faf8f3]">

                            <td class="px-5 py-4">
                                @if ($equipment->image)
                                    <img src="{{ asset('storage/' . $equipment->image) }}"
                                         class="h-16 w-24 rounded-lg object-cover"
                                         alt="{{ $equipment->name }}">
                                @else
                                    <div class="flex h-16 w-24 items-center justify-center rounded-lg bg-[#f5efe4] text-xs text-[#a4864f]">
                                        Belum ada foto
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ $equipment->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $equipment->brand }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($equipment->rental_price_per_day, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $equipment->stock }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $conditions = [
                                        'good' => 'Baik',
                                        'fair' => 'Cukup Baik',
                                        'damaged' => 'Rusak',
                                    ];
                                @endphp

                                {{ $conditions[$equipment->condition] ?? $equipment->condition }}
                            </td>

                            <td class="px-5 py-4">
                                <button type="button"
                                        wire:click="edit({{ $equipment->id }})"
                                        class="rounded-lg bg-[#f0e8d9] px-4 py-2 font-semibold text-[#947440] transition hover:bg-[#e8dcc8]">
                                    Edit
                                </button>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-5 py-8 text-center text-[#817568]">
                                Belum ada peralatan fotografi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>
