{{--
    Hero dengan foto asli. Letakkan fotonya di:  public/images/hero.jpg (atau .jpeg/.png/.webp)
    (disarankan potret/persegi, minimal 1200px). Kalau file belum ada,
    dipakai ilustrasi statis sebagai cadangan. Tidak ada animasi.
--}}
@props(['service' => null, 'rent' => null])

@php
    // Cari public/images/hero.(jpg|jpeg|png|webp)
    $foto = collect(['jpg', 'jpeg', 'png', 'webp'])
        ->map(fn ($ext) => "images/hero.$ext")
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp


<figure {{ $attributes->class('relative isolate overflow-hidden rounded-[2rem] bg-ink shadow-2xl shadow-ink/25') }}
        aria-label="Foto hasil sesi studio">

    @if ($foto)
        <img src="{{ asset($foto) }}" alt="Contoh hasil foto Studio Fotografi"
             class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink/40 via-transparent to-ink/70" aria-hidden="true"></div>
    @else
        <svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 h-full w-full" aria-hidden="true">
            <defs>
                <linearGradient id="vf-sky" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#1D2940"/>
                    <stop offset=".5" stop-color="#B8672C"/>
                    <stop offset="1" stop-color="#F4C58A"/>
                </linearGradient>
            </defs>
            <rect width="400" height="500" fill="url(#vf-sky)"/>
            <circle cx="250" cy="300" r="58" fill="#FDE4B5"/>
            <path d="M0 392c80-28 150-18 220 4s120 6 180-16v120H0z" fill="#26304A"/>
            <g fill="#121A2A">
                <circle cx="186" cy="318" r="13"/><path d="M186 303l24 8-24 8-24-8z"/><rect x="170" y="334" width="32" height="76" rx="16"/>
                <circle cx="226" cy="324" r="12"/><rect x="211" y="339" width="30" height="71" rx="15"/>
            </g>
            <path d="M0 430c90-18 170-8 240 6s110 6 160-6v70H0z" fill="#121A2A"/>
        </svg>
    @endif

    {{-- Sudut bidikan --}}
    <div class="pointer-events-none absolute inset-5 text-white/85" aria-hidden="true">
        <span class="absolute left-0 top-0 h-7 w-7 rounded-tl-md border-l-2 border-t-2 border-current"></span>
        <span class="absolute right-0 top-0 h-7 w-7 rounded-tr-md border-r-2 border-t-2 border-current"></span>
        <span class="absolute bottom-0 left-0 h-7 w-7 rounded-bl-md border-b-2 border-l-2 border-current"></span>
        <span class="absolute bottom-0 right-0 h-7 w-7 rounded-br-md border-b-2 border-r-2 border-current"></span>
    </div>

    <div class="absolute inset-x-0 top-0 flex items-center justify-between px-9 pt-8 text-xs font-medium tabular-nums text-white/90" aria-hidden="true">
        <span class="rounded bg-white/15 px-2 py-0.5 backdrop-blur">AF-S</span>
        <span>1/125 &nbsp; f/2.8 &nbsp; ISO 100</span>
    </div>

    <div class="absolute inset-x-6 bottom-6 grid grid-cols-2 divide-x divide-white/20 rounded-2xl bg-ink/70 px-2 py-3 text-white backdrop-blur-md">
        <div class="px-3">
            <p class="text-xs text-white/70">Sesi foto</p>
            <p class="font-display text-base font-semibold tabular-nums">{{ $service ?? 'Segera hadir' }}</p>
        </div>
        <div class="px-3">
            <p class="text-xs text-white/70">Sewa alat</p>
            <p class="font-display text-base font-semibold tabular-nums">{{ $rent ?? 'Segera hadir' }}</p>
        </div>
    </div>
</figure>
