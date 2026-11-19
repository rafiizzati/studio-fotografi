<x-layouts::app :title="__('Manajemen Layanan')">
    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Manajemen Layanan
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Tambahkan dan kelola informasi serta foto layanan fotografi.
            </p>
        </div>

        <livewire:photography::service-manager />

    </div>
</x-layouts::app>