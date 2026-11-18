
<x-layouts::app :title="__('Manajemen Rekening Bank Fotografer')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold">
                Manajemen Rekening Bank Fotografer
            </h1>
            <p class="text-sm text-zinc-500">
                Kelola dan verifikasi rekening bank milik fotografer.
            </p>
        </div>

        @if (session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-4 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">

            <table class="w-full text-sm">

                <thead class="bg-zinc-100 dark:bg-zinc-800">
                    <tr>
                        <th class="p-3 text-left">Fotografer</th>
                        <th class="p-3 text-left">Bank</th>
                        <th class="p-3 text-left">Pemilik Rekening</th>
                        <th class="p-3 text-left">Nomor Rekening</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Tindakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bankAccounts as $bankAccount)

                        <tr class="border-t border-zinc-200 dark:border-zinc-700">

                            <td class="p-3">
                                {{ $bankAccount->photographer->name ?? '-' }}
                            </td>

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
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">

                                @if ($bankAccount->verification_status === 'pending')

                                    <div class="flex flex-col gap-2">

                                        <form
                                            action="{{ route('admin.bank-accounts.verify', $bankAccount) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="verification_status"
                                                value="verified"
                                            >

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-green-600 px-3 py-2 text-white hover:bg-green-700"
                                            >
                                                Verifikasi
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('admin.bank-accounts.verify', $bankAccount) }}"
                                            method="POST"
                                            class="flex flex-col gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="verification_status"
                                                value="rejected"
                                            >

                                            <textarea
                                                name="rejection_reason"
                                                placeholder="Alasan penolakan"
                                                required
                                                class="w-full rounded-lg border border-zinc-300 p-2 text-zinc-900"
                                            ></textarea>

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-red-600 px-3 py-2 text-white hover:bg-red-700"
                                            >
                                                Tolak
                                            </button>
                                        </form>

                                    </div>

                                @else

                                    <div class="text-xs text-zinc-500">
                                        {{ $bankAccount->verified_at?->format('d-m-Y H:i') ?? '-' }}
                                        <br>
                                        Oleh: {{ $bankAccount->verifier->name ?? '-' }}
                                    </div>

                                    @if ($bankAccount->rejection_reason)
                                        <p class="mt-2 text-red-600">
                                            Alasan: {{ $bankAccount->rejection_reason }}
                                        </p>
                                    @endif

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-6 text-center text-zinc-500">
                                Belum ada rekening bank fotografer.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>

        <div>
            {{ $bankAccounts->links() }}
        </div>

    </div>

</x-layouts::app>
