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

<div class="space-y-6">

    {{-- Pesan berhasil --}}
    @if (session()->has('message'))
    <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
        {{ session('message') }}
    </div>
    @endif

    {{-- Form peralatan --}}
    <form wire:submit="save"
        class="space-y-6 rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">

        <div class="border-b border-zinc-700 pb-4">
            <h2 class="text-lg font-bold text-white">
                {{ $editingId ? 'Edit Peralatan' : 'Tambah Peralatan Baru' }}
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Lengkapi informasi peralatan fotografi di bawah ini.
            </p>
        </div>

        {{-- Nama --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Nama Peralatan
            </label>

            <input type="text"
                wire:model="name"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                placeholder="Contoh: Canon EOS R6">

            @error('name')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Merek --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Merek
            </label>

            <input type="text"
                wire:model="brand"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                placeholder="Contoh: Canon">

            @error('brand')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Spesifikasi --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Spesifikasi
            </label>

            <textarea wire:model="specification"
                rows="4"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                placeholder="Jelaskan spesifikasi peralatan..."></textarea>

            @error('specification')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga dan stok --}}
        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">
                    Harga Sewa per Hari (Rp)
                </label>

                <input type="number"
                    wire:model="rental_price_per_day"
                    min="0"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                    placeholder="150000">

                @error('rental_price_per_day')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-zinc-300">
                    Jumlah Stok
                </label>

                <input type="number"
                    wire:model="stock"
                    min="0"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20">

                @error('stock')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Kondisi --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Kondisi Peralatan
            </label>

            <select wire:model="condition"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20">

                <option value="good">Baik</option>
                <option value="fair">Cukup Baik</option>
                <option value="damaged">Rusak</option>

            </select>

            @error('condition')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Foto --}}
        <div>
            <label class="mb-2 block text-sm font-medium text-zinc-300">
                Foto Peralatan
            </label>

            <input type="file"
                wire:model="image"
                accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-sm text-zinc-300 file:mr-4 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-amber-400">

            <p class="mt-2 text-xs text-zinc-500">
                Format JPG, PNG, atau WebP. Maksimal 2 MB.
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

                <img src="{{ $image->temporaryUrl() }}"
                    class="h-48 w-full rounded-xl border border-zinc-700 object-cover md:w-80">
            </div>
            @elseif ($currentImage)
            <div class="mt-4">
                <p class="mb-2 text-sm font-medium text-zinc-300">
                    Foto Saat Ini
                </p>

                <img src="{{ asset('storage/' . $currentImage) }}"
                    class="h-48 w-full rounded-xl border border-zinc-700 object-cover md:w-80">
            </div>
            @endif
        </div>

        {{-- Tombol --}}
        <div class="flex flex-wrap gap-3 border-t border-zinc-700 pt-5">

            <button type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-amber-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400 disabled:opacity-50">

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
                class="rounded-lg border border-zinc-700 px-6 py-2.5 text-sm font-medium text-zinc-300 transition hover:bg-zinc-800">
                Batal
            </button>
            @endif

        </div>
    </form>

    {{-- Daftar peralatan --}}
    <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-700 p-6">
            <h2 class="text-lg font-bold text-white">
                Daftar Peralatan
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Daftar seluruh peralatan fotografi yang tersedia.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                    <tr>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Merek</th>
                        <th class="px-6 py-4">Harga Sewa</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Kondisi</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">

                    @forelse ($equipments as $equipment)
                    <tr class="transition hover:bg-zinc-800/70">

                        <td class="px-6 py-4">
                            @if ($equipment->image)
                            <img src="{{ asset('storage/' . $equipment->image) }}"
                                class="h-16 w-24 rounded-lg object-cover"
                                alt="{{ $equipment->name }}">
                            @else
                            <div class="flex h-16 w-24 items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 text-xs text-zinc-500">
                                Belum ada foto
                            </div>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-medium text-white">
                            {{ $equipment->name }}
                        </td>

                        <td class="px-6 py-4 text-zinc-300">
                            {{ $equipment->brand }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                            Rp {{ number_format($equipment->rental_price_per_day, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-zinc-300">
                            {{ $equipment->stock }}
                        </td>

                        <td class="px-6 py-4">
                            @php
                            $conditions = [
                            'good' => ['Baik', 'border-green-500/20 bg-green-500/10 text-green-400'],
                            'fair' => ['Cukup Baik', 'border-amber-500/20 bg-amber-500/10 text-amber-400'],
                            'damaged' => ['Rusak', 'border-red-500/20 bg-red-500/10 text-red-400'],
                            ];

                            $kondisi = $conditions[$equipment->condition]
                            ?? [$equipment->condition, 'border-zinc-600 bg-zinc-800 text-zinc-300'];
                            @endphp

                            <span class="rounded-full border px-3 py-1 text-xs font-medium {{ $kondisi[1] }}">
                                {{ $kondisi[0] }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <button type="button"
                                wire:click="edit({{ $equipment->id }})"
                                class="rounded-lg border border-amber-500/20 bg-amber-500/10 px-4 py-2 text-xs font-semibold text-amber-400 transition hover:bg-amber-500/20">
                                Edit
                            </button>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-zinc-500">
                            Belum ada peralatan fotografi.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>