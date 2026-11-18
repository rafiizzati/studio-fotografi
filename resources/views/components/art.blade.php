{{--
    Ilustrasi pengganti foto. Satu komponen untuk layanan dan alat sewa,
    jadi logika pencocokan nama tidak lagi diulang di tiap kartu.
    Pakai: <x-art :name="$service->name" class="h-48" />
           <x-art :name="$item->name" kind="gear" class="h-40" />
--}}
@props(['name' => '', 'kind' => 'service'])

@php
    $n = \Illuminate\Support\Str::lower($name);
    $gear = $kind === 'gear';

    $type = $gear
        ? match (true) {
            \Illuminate\Support\Str::contains($n, ['lensa', 'lens'])                      => 'lens',
            \Illuminate\Support\Str::contains($n, ['light', 'lampu', 'godox', 'flash'])   => 'light',
            default                                                   => 'camera',
        }
        : match (true) {
            \Illuminate\Support\Str::contains($n, ['wisuda'])                             => 'wisuda',
            \Illuminate\Support\Str::contains($n, ['wedding', 'pre', 'nikah'])            => 'wedding',
            \Illuminate\Support\Str::contains($n, ['produk', 'katalog', 'umkm'])          => 'produk',
            \Illuminate\Support\Str::contains($n, ['family', 'keluarga'])                 => 'family',
            default                                                   => 'camera',
        };

    $tone = $gear
        ? 'bg-gradient-to-br from-ink-soft to-ink text-[#E9A25B]'
        : 'bg-gradient-to-br text-ink ' . match ($type) {
            'wisuda'  => 'from-[#DCE4F2] to-[#B4C3E0]',
            'wedding' => 'from-[#F8DFD0] to-[#E7B79A]',
            'produk'  => 'from-[#F9E6C9] to-[#EBC28E]',
            default   => 'from-[#E6E2D6] to-[#CFC8B4]',
        };
@endphp

<div {{ $attributes->class(['relative grid place-items-center overflow-hidden', $tone]) }}>
    <svg viewBox="0 0 240 160" class="h-full max-h-full w-full max-w-[17rem] p-5" fill="none" aria-hidden="true">
        @switch($type)
            @case('wisuda')
                <circle cx="120" cy="88" r="54" fill="#fff" fill-opacity=".45"/>
                <path d="M80 90v24c0 9 18 18 40 18s40-9 40-18V90" fill="#121A2A"/>
                <path d="M120 44l80 30-80 30-80-30z" fill="#1D2940" stroke="#121A2A" stroke-width="3" stroke-linejoin="round"/>
                <path d="M186 79v38" stroke="#A85D14" stroke-width="4" stroke-linecap="round"/>
                <circle cx="186" cy="122" r="6" fill="#E9A25B"/>
                <circle cx="120" cy="74" r="4" fill="#E9A25B"/>
                @break

            @case('produk')
                <path d="M18 18l86 52-86 30z" fill="#fff" fill-opacity=".4"/>
                <ellipse cx="124" cy="142" rx="52" ry="8" fill="#121A2A" fill-opacity=".14"/>
                <rect x="100" y="58" width="48" height="80" rx="14" fill="#fff" stroke="#121A2A" stroke-width="3"/>
                <rect x="112" y="36" width="24" height="26" rx="5" fill="#121A2A"/>
                <rect x="108" y="26" width="32" height="12" rx="4" fill="#A85D14"/>
                <rect x="108" y="82" width="32" height="34" rx="6" fill="#F7E6D0" stroke="#A85D14" stroke-width="2"/>
                <path d="M116 94h16M116 102h10" stroke="#A85D14" stroke-width="2.5" stroke-linecap="round"/>
                @break

            @case('wedding')
                <circle cx="100" cy="94" r="38" stroke="#A85D14" stroke-width="9"/>
                <circle cx="140" cy="94" r="38" stroke="#121A2A" stroke-width="9"/>
                <path d="M120 61.7A38 38 0 0 1 138 94" stroke="#A85D14" stroke-width="9"/>
                <path d="M140 34l11 12-11 16-11-16z" fill="#CFE6FF" stroke="#121A2A" stroke-width="2.5" stroke-linejoin="round"/>
                @break

            @case('family')
                <circle cx="84" cy="56" r="14" fill="#121A2A"/>
                <rect x="67" y="74" width="34" height="64" rx="17" fill="#1D2940"/>
                <circle cx="156" cy="56" r="14" fill="#A85D14"/>
                <rect x="139" y="74" width="34" height="64" rx="17" fill="#A85D14" fill-opacity=".85"/>
                <circle cx="120" cy="92" r="11" fill="#E9A25B"/>
                <rect x="107" y="108" width="26" height="30" rx="12" fill="#fff" stroke="#121A2A" stroke-width="3"/>
                @break

            @case('lens')
                <circle cx="120" cy="80" r="58" stroke="currentColor" stroke-width="4"/>
                <circle cx="120" cy="80" r="42" stroke="currentColor" stroke-width="3" stroke-opacity=".7"/>
                <circle cx="120" cy="80" r="26" fill="currentColor" fill-opacity=".18" stroke="currentColor" stroke-width="3"/>
                <path d="M103 70a20 20 0 0 1 14-11" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                @for ($i = 0; $i < 12; $i++)
                    <path d="M120 24v7" stroke="currentColor" stroke-width="3" stroke-linecap="round" transform="rotate({{ $i * 30 }} 120 80)"/>
                @endfor
                @break

            @case('light')
                <rect x="60" y="20" width="120" height="72" rx="8" stroke="currentColor" stroke-width="4"/>
                <path d="M60 44h120M60 68h120M100 20v72M140 20v72" stroke="currentColor" stroke-width="2.5" stroke-opacity=".6"/>
                <path d="M120 92v38M96 144l24-14 24 14" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                @break

            @default
                <rect x="42" y="52" width="156" height="84" rx="14" stroke="currentColor" stroke-width="4"/>
                <path d="M92 52l8-14h40l8 14" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/>
                <circle cx="120" cy="94" r="27" stroke="currentColor" stroke-width="4"/>
                <circle cx="120" cy="94" r="12" fill="currentColor" fill-opacity=".25" stroke="currentColor" stroke-width="3"/>
                <circle cx="176" cy="70" r="4" fill="currentColor"/>
        @endswitch
    </svg>
</div>
