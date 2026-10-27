<?php

use App\Models\PhotographyService;
use App\Models\Equipment;
use Livewire\Component;

new class extends Component
{
    public $services;
    public $equipment;

    public function mount()
    {
        $this->services = PhotographyService::where('status', 'active')->get();
        $this->equipment = Equipment::where('stock', '>', 0)->get();
    }
};
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Kolom Layanan -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4 border-b pb-2">Layanan Fotografi</h2>
        <ul class="space-y-4">
            @forelse($services as $s)
                <li class="border-b pb-2">
                    <div class="font-semibold text-lg">{{ $s->name }}</div>
                    <div class="text-gray-600 text-sm">{{ $s->description }}</div>
                    <div class="text-blue-600 font-bold mt-1">Rp {{ number_format($s->price) }} / {{ $s->duration_hours }} jam</div>
                </li>
            @empty
                <li class="text-gray-500">Belum ada layanan aktif.</li>
            @endforelse
        </ul>
    </div>

    <!-- Kolom Peralatan -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4 border-b pb-2">Peralatan Fotografi</h2>
        <ul class="space-y-4">
            @forelse($equipment as $e)
                <li class="border-b pb-2">
                    <div class="font-semibold text-lg">{{ $e->name }}</div>
                    <div class="text-gray-600 text-sm">{{ $e->brand }} - {{ $e->specification }}</div>
                    <div class="text-blue-600 font-bold mt-1">Rp {{ number_format($e->rental_price_per_day) }} / hari</div>
                    <div class="text-sm text-gray-500">Stok: {{ $e->stock }}</div>
                </li>
            @empty
                <li class="text-gray-500">Belum ada peralatan tersedia.</li>
            @endforelse
        </ul>
    </div>
</div>