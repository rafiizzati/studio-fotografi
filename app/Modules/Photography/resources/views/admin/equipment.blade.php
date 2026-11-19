<x-layouts::app :title="__('Manajemen Peralatan')">
    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Manajemen Peralatan
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Tambahkan dan kelola informasi, stok, harga sewa, serta foto peralatan fotografi.
            </p>
        </div>

        <livewire:photography::equipment-manager />

    </div>
</x-layouts::app>