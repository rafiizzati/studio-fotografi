@php
    $input = 'w-full rounded-2xl border border-line bg-white px-4 py-3 transition focus:border-brass';
@endphp

<x-public-layout title="Daftarkan studio">

    <section class="mx-auto max-w-2xl px-5 pb-6 pt-12 md:pt-20">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-brass underline-offset-4 hover:underline">Beranda</a>

        <h1 class="mt-4 font-display text-4xl font-semibold leading-[1.05] tracking-tight md:text-5xl">Daftarkan studio</h1>
        <p class="mt-4 text-lg leading-relaxed text-mute">
            Isi data studio dan unggah portofolio. Tim kami akan meninjau pengajuanmu.
        </p>

        @if ($errors->any())
            <div class="mt-8 rounded-2xl border border-[#F2C4B5] bg-[#FBEDE8] p-4 text-sm text-[#8A2F10]" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('studio.register.store') }}" enctype="multipart/form-data" class="mt-10 space-y-5">
            @csrf

            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold">Nama studio</span>
                <input name="name" value="{{ old('name') }}" required placeholder="Contoh: Senja Frame" class="{{ $input }}">
            </label>

            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold">Kota</span>
                    <input name="city" value="{{ old('city') }}" required class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold">Nama penanggung jawab</span>
                    <input name="pj_name" value="{{ old('pj_name') }}" required class="{{ $input }}">
                </label>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold">Email</span>
                    <input name="email" type="email" value="{{ old('email') }}" required class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold">WhatsApp</span>
                    <input name="whatsapp" type="tel" value="{{ old('whatsapp') }}" required placeholder="0812-xxxx-xxxx" class="{{ $input }}">
                </label>
            </div>

            <fieldset>
                <legend class="mb-2 text-sm font-semibold">Jenis layanan yang ditawarkan</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach (\App\Support\ServiceCategory::ALL as $category)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="categories[]" value="{{ $category }}" class="peer sr-only"
                                   @checked(in_array($category, old('categories', []), true))>
                            <span class="block rounded-full border border-line bg-white px-4 py-2 text-sm font-semibold text-mute transition peer-checked:border-brass peer-checked:bg-brass peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-brass">{{ $category }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold">Deskripsi singkat <span class="font-normal text-mute">(opsional)</span></span>
                <textarea name="description" rows="3" class="{{ $input }}">{{ old('description') }}</textarea>
            </label>

            <label class="block">
                <span class="mb-1.5 block text-sm font-semibold">Portofolio (foto contoh hasil kerja)</span>
                <input id="portfolio" name="portfolio[]" type="file" multiple required
                       accept="image/jpeg,image/png,image/webp"
                       onchange="document.getElementById('fcount').textContent = this.files.length + ' foto dipilih' + (this.files.length < 3 ? ' (minimal 3)' : '')"
                       class="{{ $input }} file:mr-3 file:rounded-full file:border-0 file:bg-brass-soft file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brass-deep">
                <span id="fcount" class="mt-1.5 block text-xs text-mute">Pilih 3 sampai 10 foto. JPG, PNG, atau WebP, maksimal 2 MB per foto.</span>
            </label>

            <x-button type="submit" size="lg" class="w-full">Kirim pengajuan</x-button>
        </form>
    </section>

</x-public-layout>