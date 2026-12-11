<x-layouts::app :title="__('Manajemen Pesanan')">

    @php
        $badge = [
            'pending'   => 'bg-amber-950 text-amber-300',
            'confirmed' => 'bg-sky-950 text-sky-300',
            'completed' => 'bg-green-950 text-green-300',
            'cancelled' => 'bg-zinc-800 text-zinc-400',
        ];
        $totalSemua = $counts->sum();
    @endphp

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Pesanan</h1>
            <p class="mt-1 text-sm text-zinc-400">Pesanan yang masuk ke studio ini. Konfirmasi, selesaikan, atau batalkan.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-800 bg-red-950/60 p-4 text-sm font-medium text-red-300" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Filter status --}}
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status">
            <a href="{{ route('admin.orders.index') }}"
               class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $status === null ? 'border-amber-500 bg-amber-500 text-zinc-950' : 'border-zinc-700 text-zinc-300 hover:border-zinc-500' }}">
                Semua ({{ $totalSemua }})
            </a>

            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                   class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $status === $key ? 'border-amber-500 bg-amber-500 text-zinc-950' : 'border-zinc-700 text-zinc-300 hover:border-zinc-500' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        {{-- Tabel pesanan --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">Pesanan</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">Isi pesanan</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($orders as $order)
                            @php $next = \App\Models\Order::TRANSITIONS[$order->status] ?? []; @endphp

                            <tr class="align-top transition hover:bg-zinc-800/70">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white">{{ $order->order_number }}</p>
                                    <p class="text-xs text-zinc-500">Dibuat {{ $order->created_at->format('d M Y') }}</p>
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $order->customer?->name ?? '-' }}
                                    <p class="text-xs text-zinc-500">{{ $order->customer?->email }}</p>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-zinc-300">
                                    {{ $order->scheduled_at?->locale('id')->translatedFormat('l, d F Y') ?? '-' }}
                                    <p class="text-xs text-zinc-500">{{ $order->scheduled_at?->format('H:i') }} WIB</p>
                                </td>

                                <td class="px-6 py-4">
                                    <ul class="space-y-1 text-zinc-300">
                                        @foreach ($order->items as $item)
                                            <li>
                                                {{ $item->name_snapshot }}
                                                <span class="text-xs text-zinc-500">· {{ $item->item_type === 'equipment' ? 'Alat' : 'Paket' }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-white">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$order->status] ?? 'bg-zinc-800 text-zinc-400' }}">
                                        {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    @if ($next === [])
                                        <span class="text-xs text-zinc-500">Final</span>
                                    @else
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($next as $to)
                                                <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                                                      @if ($to === 'cancelled') onsubmit="return confirm('Batalkan pesanan ini? Sesinya akan terbuka lagi untuk pelanggan lain.')" @endif>
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $to }}">
                                                    <button type="submit"
                                                            class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $to === 'cancelled' ? 'bg-red-950 text-red-300 hover:bg-red-900' : 'bg-amber-500 text-zinc-950 hover:bg-amber-400' }}">
                                                        {{ match ($to) {
                                                            'confirmed' => 'Konfirmasi',
                                                            'completed' => 'Selesaikan',
                                                            'cancelled' => 'Batalkan',
                                                        } }}
                                                    </button>
                                                </form>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-zinc-500">
                                    {{ $status ? 'Tidak ada pesanan dengan status ini.' : 'Belum ada pesanan masuk.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-zinc-800 px-6 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

    </div>

</x-layouts::app>