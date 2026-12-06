<x-layouts::app :title="$studio->name">

    <div class="flex flex-col gap-6">

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('super.studios.index') }}" class="text-sm font-semibold text-amber-400 hover:text-amber-300">Semua studio</a>
                <h1 class="mt-2 text-2xl font-bold text-white">{{ $studio->name }}</h1>
                <p class="mt-1 text-sm text-zinc-400">{{ $studio->city ?? 'Kota belum diisi' }} · /studio/{{ $studio->slug }}</p>
            </div>

            <form method="POST" action="{{ route('super.studios.toggle', $studio) }}"
                  onsubmit="return confirm('{{ $studio->isActive() ? 'Nonaktifkan' : 'Aktifkan' }} studio ini?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-semibold {{ $studio->isActive() ? 'bg-red-950 text-red-300 hover:bg-red-900' : 'bg-green-950 text-green-300 hover:bg-green-900' }}">
                    {{ $studio->isActive() ? 'Nonaktifkan studio' : 'Aktifkan studio' }}
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">{{ session('success') }}</div>
        @endif

        @if ($studio->description)
            <p class="max-w-2xl text-sm leading-relaxed text-zinc-300">{{ $studio->description }}</p>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">

            {{-- Akun --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white">Akun studio</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse ($studio->admins as $admin)
                        <li class="flex justify-between gap-3"><span class="text-zinc-200">{{ $admin->name }} <span class="text-zinc-500">({{ $admin->email }})</span></span><span class="text-amber-400">Admin</span></li>
                    @empty
                        <li class="text-zinc-500">Belum ada admin.</li>
                    @endforelse
                    @foreach ($studio->photographers as $p)
                        <li class="flex justify-between gap-3"><span class="text-zinc-200">{{ $p->name }} <span class="text-zinc-500">({{ $p->email }})</span></span><span class="text-zinc-400">Fotografer</span></li>
                    @endforeach
                </ul>
            </div>

            {{-- Layanan --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white">Layanan</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse ($studio->services as $service)
                        <li class="flex justify-between gap-3">
                            <span class="text-zinc-200">{{ $service->name }} <span class="text-zinc-500">· {{ $service->category ?? 'Tanpa kategori' }}</span></span>
                            <span class="whitespace-nowrap text-zinc-300">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="text-zinc-500">Belum ada layanan.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Peralatan --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white">Peralatan sewa</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse ($studio->equipment as $item)
                        <li class="flex justify-between gap-3">
                            <span class="text-zinc-200">{{ $item->name }} <span class="text-zinc-500">· stok {{ $item->stock }}</span></span>
                            <span class="whitespace-nowrap text-zinc-300">Rp {{ number_format($item->rental_price_per_day, 0, ',', '.') }}/hari</span>
                        </li>
                    @empty
                        <li class="text-zinc-500">Belum ada alat.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Pesanan --}}
            <div class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">
                <h2 class="text-lg font-semibold text-white">Pesanan terbaru</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse ($recentOrders as $order)
                        <li class="flex justify-between gap-3">
                            <span class="text-zinc-200">{{ $order->order_number }} <span class="text-zinc-500">· {{ $order->customer?->name ?? '-' }}</span></span>
                            <span class="whitespace-nowrap text-zinc-300">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="text-zinc-500">Belum ada pesanan.</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>

</x-layouts::app>