
<x-layouts::app :title="__('Rekening Bank Saya')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold">
                Rekening Bank Saya
            </h1>

            <p class="text-sm text-zinc-500">
                Tambahkan rekening bank untuk menerima pembayaran komisi fotografi.
            </p>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-4 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Tambah Rekening --}}
        <div class="rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">

            <h2 class="mb-4 text-lg font-semibold">
                Tambah Rekening Bank
            </h2>

            <form
                action="{{ route('photographer.bank-accounts.store') }}"
                method="POST"
                class="flex flex-col gap-4"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Nama Bank
                    </label>

                    <input
                        type="text"
                        name="bank_name"
                        value="{{ old('bank_name') }}"
                        placeholder="Contoh: BCA, BRI, Mandiri"
                        required
                        class="w-full rounded-lg border border-zinc-300 bg-transparent p-3 dark:border-zinc-600"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Nama Pemilik Rekening
                    </label>

                    <input
                        type="text"
                        name="account_holder"
                        value="{{ old('account_holder') }}"
                        placeholder="Masukkan nama pemilik rekening"
                        required
                        class="w-full rounded-lg border border-zinc-300 bg-transparent p-3 dark:border-zinc-600"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Nomor Rekening
                    </label>

                    <input
                        type="text"
                        name="account_number"
                        value="{{ old('account_number') }}"
                        placeholder="Masukkan nomor rekening"
                        required
                        class="w-full rounded-lg border border-zinc-300 bg-transparent p-3 dark:border-zinc-600"
                    >
                </div>

                <div>
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700"
                    >
                        Ajukan Rekening
                    </button>
                </div>

            </form>

        </div>

        {{-- Riwayat Rekening --}}
        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">

            <div class="p-4">
                <h2 class="text-lg font-semibold">
                    Riwayat Rekening Bank
                </h2>
            </div>

            <table class="w-full text-sm">

                <thead class="bg-zinc-100 dark:bg-zinc-800">
                    <tr>
                        <th class="p-3 text-left">Bank</th>
                        <th class="p-3 text-left">Pemilik Rekening</th>
                        <th class="p-3 text-left">Nomor Rekening</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bankAccounts as $bankAccount)

                        <tr class="border-t border-zinc-200 dark:border-zinc-700">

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
                                    <span class="rounded bg-green-100 px-2 py-1 text-green-700">
                                        Terverifikasi
                                    </span>

                                @elseif ($bankAccount->verification_status === 'rejected')
                                    <span class="rounded bg-red-100 px-2 py-1 text-red-700">
                                        Ditolak
                                    </span>

                                @else
                                    <span class="rounded bg-yellow-100 px-2 py-1 text-yellow-700">
                                        Menunggu Verifikasi
                                    </span>
                                @endif

                                @if ($bankAccount->rejection_reason)
                                    <p class="mt-2 text-red-600">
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

</x-layouts::app>
