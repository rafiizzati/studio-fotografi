<x-layouts::app :title="__('Manajemen Rekening Bank Fotografer')">

    <div class="flex flex-col gap-6">

        {{-- Judul halaman --}}
        <div>
            <h1 class="text-2xl font-bold text-white">
                Manajemen Rekening Bank Fotografer
            </h1>

            <p class="mt-1 text-sm text-zinc-400">
                Kelola dan verifikasi rekening bank milik fotografer.
            </p>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-700 bg-green-950/60 p-4 text-sm font-medium text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-700 bg-red-950/60 p-4 text-sm text-red-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel rekening --}}
        <div class="overflow-hidden rounded-xl border border-zinc-700 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-700 p-6">
                <h2 class="text-lg font-bold text-white">
                    Daftar Rekening Bank
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Nomor rekening disamarkan, hanya empat digit terakhir yang terlihat.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-zinc-800 text-xs uppercase tracking-wider text-amber-400">
                        <tr>
                            <th class="px-6 py-4">Fotografer</th>
                            <th class="px-6 py-4">Bank</th>
                            <th class="px-6 py-4">Pemilik Rekening</th>
                            <th class="px-6 py-4">Nomor Rekening</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">
                        @forelse ($bankAccounts as $bankAccount)

                            <tr class="align-top transition hover:bg-zinc-800/70">

                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $bankAccount->photographer->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $bankAccount->bank_name }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ $bankAccount->account_holder }}
                                </td>

                                <td class="px-6 py-4 text-zinc-300">
                                    {{ \Illuminate\Support\Str::mask($bankAccount->account_number, '*', 0, -4) }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($bankAccount->verification_status === 'verified')
                                        <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                            Terverifikasi
                                        </span>
                                    @elseif ($bankAccount->verification_status === 'rejected')
                                        <span class="rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-400">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-400">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">

                                    @if ($bankAccount->verification_status === 'pending')

                                        <div class="flex min-w-56 flex-col gap-3">

                                            {{-- Verifikasi --}}
                                            <form
                                                action="{{ route('admin.bank-accounts.verify', $bankAccount) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="verification_status" value="verified">

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-500"
                                                >
                                                    Verifikasi
                                                </button>
                                            </form>

                                            {{-- Tolak --}}
                                            <form
                                                action="{{ route('admin.bank-accounts.verify', $bankAccount) }}"
                                                method="POST"
                                                class="flex flex-col gap-2"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="verification_status" value="rejected">

                                                <textarea
                                                    name="rejection_reason"
                                                    placeholder="Alasan penolakan"
                                                    required
                                                    rows="2"
                                                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 p-2 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                                                ></textarea>

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-500"
                                                >
                                                    Tolak
                                                </button>
                                            </form>

                                        </div>

                                    @else

                                        <div class="text-xs text-zinc-400">
                                            {{ $bankAccount->verified_at?->format('d-m-Y H:i') ?? '-' }}
                                            <br>
                                            Oleh: {{ $bankAccount->verifier->name ?? '-' }}
                                        </div>

                                        @if ($bankAccount->rejection_reason)
                                            <p class="mt-2 text-xs text-red-400">
                                                Alasan: {{ $bankAccount->rejection_reason }}
                                            </p>
                                        @endif

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada rekening bank fotografer.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="border-t border-zinc-700 p-4">
                {{ $bankAccounts->links() }}
            </div>

        </div>

    </div>

</x-layouts::app>