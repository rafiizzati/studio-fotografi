<x-layouts.photographer :title="'Rekening Bank Saya'">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Rekening Bank Saya
            </h1>

            <p class="text-sm text-zinc-400">
                Tambahkan rekening bank untuk menerima pembayaran komisi fotografi.
            </p>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-500/10 p-4 text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-500/10 p-4 text-red-400">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Tambah Rekening --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">

            <h2 class="mb-4 text-lg font-semibold text-white">
                Tambah Rekening Bank
            </h2>

            <form
                action="{{ route('photographer.bank-accounts.store') }}"
                method="POST"
                class="flex flex-col gap-4"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Nama Bank
                    </label>

                    <input
                        type="text"
                        name="bank_name"
                        value="{{ old('bank_name') }}"
                        placeholder="Contoh: BCA, BRI, Mandiri"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Nama Pemilik Rekening
                    </label>

                    <input
                        type="text"
                        name="account_holder"
                        value="{{ old('account_holder') }}"
                        placeholder="Masukkan nama pemilik rekening"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-zinc-300">
                        Nomor Rekening
                    </label>

                    <input
                        type="text"
                        name="account_number"
                        value="{{ old('account_number') }}"
                        placeholder="Masukkan nomor rekening"
                        required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-3 text-white"
                    >
                </div>

                <div>
                    <button
                        type="submit"
                        class="rounded-lg bg-amber-500 px-5 py-3 font-medium text-zinc-950 transition hover:bg-amber-400"
                    >
                        Ajukan Rekening
                    </button>
                </div>

            </form>

        </div>

        {{-- Riwayat Rekening --}}
        <div class="overflow-x-auto rounded-xl border border-zinc-800 bg-zinc-900">

            <div class="p-4">
                <h2 class="text-lg font-semibold text-white">
                    Riwayat Rekening Bank
                </h2>
            </div>

            <table class="w-full text-left text-sm">

                <thead class="bg-zinc-800 text-zinc-300">
                    <tr>
                        <th class="p-3">Bank</th>
                        <th class="p-3">Pemilik Rekening</th>
                        <th class="p-3">Nomor Rekening</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody class="text-zinc-300">

                    @forelse ($bankAccounts as $bankAccount)

                        <tr class="border-t border-zinc-800">

                            <td class="p-3">
                                {{ $bankAccount->bank_name }}
                            </td>

                            <td class="p-3">
                                {{ $bankAccount->account_holder }}
                            </td>

                            <td class="p-3">
                                {{ \Illuminate\Support\Str::mask($bankAccount->account_number, '*', 0, -4) }}
                            </td>

                            <td class="p-3">

                                @if ($bankAccount->verification_status === 'verified')
                                    <span class="rounded bg-green-500/10 px-2 py-1 text-green-400">
                                        Terverifikasi
                                    </span>

                                @elseif ($bankAccount->verification_status === 'rejected')
                                    <span class="rounded bg-red-500/10 px-2 py-1 text-red-400">
                                        Ditolak
                                    </span>

                                @else
                                    <span class="rounded bg-yellow-500/10 px-2 py-1 text-yellow-400">
                                        Menunggu Verifikasi
                                    </span>
                                @endif

                                @if ($bankAccount->rejection_reason)
                                    <p class="mt-2 text-red-400">
                                        Alasan: {{ $bankAccount->rejection_reason }}
                                    </p>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="p-6 text-center text-zinc-500">
                                Belum ada rekening bank yang diajukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.photographer>
