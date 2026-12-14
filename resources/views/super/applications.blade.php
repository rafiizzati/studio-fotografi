<x-layouts::app :title="__('Pengajuan Studio')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Pengajuan Studio</h1>
            <p class="mt-1 text-sm text-zinc-400">Tinjau studio yang ingin bergabung. Saat disetujui, studio dan akun adminnya dibuat otomatis.</p>
        </div>

        {{-- Kata sandi sementara: tampil sekali --}}
        @if (session('credentials'))
            @php $c = session('credentials'); @endphp
            <div class="rounded-xl border border-amber-500/40 bg-amber-950/40 p-5">
                <p class="font-semibold text-amber-300">Akun admin {{ $c['studio'] }} sudah siap</p>
                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-zinc-400">Email</dt>
                        <dd class="mt-0.5 font-semibold text-white">{{ $c['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-400">Kata sandi sementara</dt>
                        <dd class="mt-0.5 font-semibold text-white">{{ $c['password'] }}</dd>
                    </div>
                </dl>
                <p class="mt-3 text-xs text-amber-200/80">
                    Catat dan berikan ke pendaftar sekarang. Setelah halaman ini ditutup, kata sandi tidak ditampilkan lagi
                    (kalau hilang, pakai tombol "Buat ulang kata sandi"). Pendaftar bisa menggantinya di Pengaturan setelah masuk.
                </p>
            </div>
        @endif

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

        {{-- Tab status --}}
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status">
            @foreach (\App\Models\StudioApplication::STATUSES as $key => $label)
                <a href="{{ route('super.applications.index', ['status' => $key]) }}"
                   class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $status === $key ? 'border-amber-500 bg-amber-500 text-zinc-950' : 'border-zinc-700 text-zinc-300 hover:border-zinc-500' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        {{-- Daftar pengajuan --}}
        <div class="space-y-4">
            @forelse ($applications as $app)
                <article class="rounded-xl border border-zinc-700 bg-zinc-900 p-6 shadow-lg">

                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-white">{{ $app->name }}</h2>
                            <p class="mt-1 text-sm text-zinc-400">
                                {{ $app->city }} · {{ $app->pj_name }} · {{ $app->email }} · {{ $app->whatsapp }}
                            </p>
                            <p class="mt-1 text-xs text-zinc-500">Diajukan {{ $app->created_at->format('d M Y, H:i') }}</p>
                        </div>

                        <ul class="flex flex-wrap gap-2">
                            @foreach ($app->categories as $category)
                                <li class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-semibold text-amber-300">{{ $category }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($app->description)
                        <p class="mt-4 text-sm leading-relaxed text-zinc-300">{{ $app->description }}</p>
                    @endif

                    {{-- Portofolio --}}
                    <p class="mt-5 text-xs font-semibold uppercase tracking-wider text-zinc-500">Portofolio ({{ count($app->portfolio) }} foto)</p>
                    <div class="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-5">
                        @foreach ($app->portfolio as $path)
                            <a href="{{ asset('storage/' . $path) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $path) }}" alt="Portofolio {{ $app->name }}"
                                     class="aspect-square w-full rounded-lg object-cover transition hover:opacity-80" loading="lazy">
                            </a>
                        @endforeach
                    </div>

                    {{-- Aksi --}}
                    @if ($app->status === 'pending')
                        <div class="mt-6 flex flex-wrap items-start gap-3 border-t border-dashed border-zinc-700 pt-5">
                            <form method="POST" action="{{ route('super.applications.approve', $app) }}"
                                  onsubmit="return confirm('Setujui {{ $app->name }}? Studio dan akun admin akan dibuat.')">
                                @csrf
                                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-500">Setujui</button>
                            </form>

                            <form method="POST" action="{{ route('super.applications.reject', $app) }}" class="flex flex-1 flex-wrap gap-2">
                                @csrf
                                <input name="reason" required maxlength="500" placeholder="Alasan jika ditolak"
                                       class="min-w-[12rem] flex-1 rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500 focus:outline-none">
                                <button type="submit" class="rounded-lg bg-red-950 px-5 py-2.5 text-sm font-semibold text-red-300 hover:bg-red-900">Tolak</button>
                            </form>
                        </div>
                    @elseif ($app->status === 'approved')
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-dashed border-zinc-700 pt-5 text-sm">
                            <p class="text-zinc-400">
                                Disetujui {{ $app->reviewed_at?->format('d M Y') }}
                                @if ($app->studio)
                                    · <a href="{{ route('super.studios.show', $app->studio) }}" class="font-semibold text-amber-400 hover:text-amber-300">Lihat studio</a>
                                @endif
                            </p>

                            <form method="POST" action="{{ route('super.applications.reset-password', $app) }}"
                                  onsubmit="return confirm('Buat kata sandi sementara baru? Kata sandi lama tidak berlaku lagi.')">
                                @csrf
                                <button type="submit" class="rounded-lg bg-zinc-800 px-4 py-2 text-xs font-semibold text-zinc-200 hover:bg-zinc-700">Buat ulang kata sandi</button>
                            </form>
                        </div>
                    @else
                        <p class="mt-6 border-t border-dashed border-zinc-700 pt-5 text-sm text-zinc-400">
                            Ditolak {{ $app->reviewed_at?->format('d M Y') }} · Alasan:
                            <span class="font-semibold text-zinc-200">{{ $app->rejection_reason }}</span>
                        </p>
                    @endif

                </article>
            @empty
                <div class="rounded-xl border border-dashed border-zinc-700 px-6 py-12 text-center text-zinc-500">
                    Tidak ada pengajuan di status ini.
                </div>
            @endforelse
        </div>

    </div>

</x-layouts::app>