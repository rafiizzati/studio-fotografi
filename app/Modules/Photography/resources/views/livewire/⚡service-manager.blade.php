<?php

use App\Models\PhotographyService;
use Livewire\Component;

new class extends Component
{
    public $services;
    public $name = '';
    public $price = '';
    public $duration_hours = 1;

    public function mount()
    {
        $this->services = PhotographyService::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'duration_hours' => 'required|integer|min:1',
        ]);

        PhotographyService::create([
            'name' => $this->name,
            'price' => $this->price,
            'duration_hours' => $this->duration_hours,
            'status' => 'active',
        ]);

        $this->reset(['name', 'price', 'duration_hours']);
        $this->services = PhotographyService::orderBy('name')->get();

        session()->flash('message', 'Layanan berhasil ditambahkan.');
    }
};
?>

<div>
    <h2 class="text-2xl font-bold mb-4">Kelola Layanan Fotografi</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('message') }}</div>
    @endif

    <form wire:submit="save" class="bg-white p-4 rounded shadow mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium">Nama Layanan</label>
            <input type="text" wire:model="name" class="border rounded px-3 py-2 w-64">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Harga (Rp)</label>
            <input type="number" wire:model="price" class="border rounded px-3 py-2 w-40">
            @error('price') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Durasi (Jam)</label>
            <input type="number" wire:model="duration_hours" class="border rounded px-3 py-2 w-24">
            @error('duration_hours') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
    </form>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Durasi</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $service->name }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($service->price) }}</td>
                        <td class="px-4 py-2">{{ $service->duration_hours }} jam</td>
                        <td class="px-4 py-2">{{ $service->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-2 text-center text-gray-500">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>