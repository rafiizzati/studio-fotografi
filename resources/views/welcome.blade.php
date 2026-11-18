
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Fotografi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#faf8f3] text-[#4b4035]">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 flex items-center justify-between bg-white/95 px-8 py-5 shadow-sm backdrop-blur">
        <a href="/" class="text-2xl font-bold tracking-wide text-[#a4864f]">
            Studio Fotografi
        </a>

        <div class="flex items-center gap-6">
            <a href="#beranda" class="transition hover:text-[#a4864f]">Beranda</a>
            <a href="#tentang" class="transition hover:text-[#a4864f]">Tentang</a>
            <a href="#layanan" class="transition hover:text-[#a4864f]">Layanan</a>

            <a href="{{ route('login') }}"
               class="rounded-full bg-[#a4864f] px-6 py-2.5 font-semibold text-white transition hover:bg-[#896b39]">
                Login
            </a>
        </div>
    </nav>

    <!-- Hero -->
    <section id="beranda" class="px-8 py-28 text-center">
        <p class="mb-5 text-sm font-semibold uppercase tracking-[0.3em] text-[#a4864f]">
            Studio Fotografi Profesional
        </p>

        <h1 class="mx-auto max-w-4xl text-4xl font-bold leading-tight text-[#493d30] md:text-6xl">
            Abadikan Setiap Momen Berharga Anda
        </h1>

        <p class="mx-auto mt-7 max-w-2xl text-lg leading-relaxed text-[#817568]">
            Kami membantu mengabadikan momen spesial melalui layanan
            fotografi profesional dengan hasil berkualitas dan penuh cerita.
        </p>

        <div class="mt-10 flex flex-wrap justify-center gap-4">
            <a href="#layanan"
               class="rounded-full bg-[#a4864f] px-8 py-3 font-semibold text-white transition hover:bg-[#896b39]">
                Lihat Layanan
            </a>

            <a href="{{ route('login') }}"
               class="rounded-full border border-[#a4864f] px-8 py-3 font-semibold text-[#a4864f] transition hover:bg-[#f3ecdf]">
                Masuk Akun
            </a>
        </div>
    </section>

    <!-- Tentang Studio -->
    <section id="tentang" class="bg-white px-8 py-24 text-center">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#a4864f]">
                Tentang Kami
            </p>

            <h2 class="mt-4 text-3xl font-bold text-[#493d30] md:text-4xl">
                Mengenal Studio Fotografi
            </h2>

            <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-[#c6a66b]"></div>

            <p class="mt-8 text-lg leading-relaxed text-[#817568]">
                Studio Fotografi merupakan layanan fotografi yang
                berkomitmen memberikan pengalaman pemotretan terbaik.
                Kami mengutamakan kreativitas, kualitas, dan kepuasan
                pelanggan dalam setiap hasil karya.
            </p>
        </div>
    </section>

    <!-- Layanan -->
    <section id="layanan" class="px-8 py-24">
        <div class="mx-auto max-w-6xl">

            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#a4864f]">
                    Layanan Kami
                </p>

                <h2 class="mt-4 text-3xl font-bold text-[#493d30] md:text-4xl">
                    Pilihan Layanan Fotografi
                </h2>

                <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-[#c6a66b]"></div>

                <p class="mt-5 text-[#817568]">
                    Temukan layanan fotografi yang sesuai dengan kebutuhan Anda.
                </p>
            </div>

            <div class="mt-14 grid gap-8 md:grid-cols-3">

                <!-- Foto Wedding -->
                <div class="group overflow-hidden rounded-2xl bg-white shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img
                        src="https://images.unsplash.com/photo-1519741497674-611481863552?w=800&auto=format&fit=crop"
                        alt="Fotografi Wedding"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                    >

                    <div class="p-7">
                        <h3 class="text-xl font-bold text-[#a4864f]">
                            Foto Wedding
                        </h3>

                        <p class="mt-3 leading-relaxed text-[#817568]">
                            Mengabadikan momen pernikahan dengan hasil
                            foto yang indah, romantis, dan berkesan.
                        </p>
                    </div>
                </div>

                <!-- Foto Produk -->
                <div class="group overflow-hidden rounded-2xl bg-white shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img
                        src="https://images.unsplash.com/photo-1523270971478-8f0c6e0b2b4d?w=800&auto=format&fit=crop"
                        alt="Fotografi Produk"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                    >

                    <div class="p-7">
                        <h3 class="text-xl font-bold text-[#a4864f]">
                            Foto Produk
                        </h3>

                        <p class="mt-3 leading-relaxed text-[#817568]">
                            Fotografi produk profesional untuk kebutuhan
                            promosi bisnis dan pemasaran.
                        </p>
                    </div>
                </div>

                <!-- Foto Portrait -->
                <div class="group overflow-hidden rounded-2xl bg-white shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img
                        src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=800&auto=format&fit=crop"
                        alt="Fotografi Portrait"
                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                    >

                    <div class="p-7">
                        <h3 class="text-xl font-bold text-[#a4864f]">
                            Foto Portrait
                        </h3>

                        <p class="mt-3 leading-relaxed text-[#817568]">
                            Sesi pemotretan individu dengan konsep dan
                            gaya yang disesuaikan dengan keinginan Anda.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    
<!-- Ajakan Login -->
<section class="bg-[#a4864f] px-8 py-24 text-center text-white">
    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#f3e8d2]">
        Studio Fotografi
    </p>

    <h2 class="mx-auto mt-8 max-w-3xl text-3xl font-bold leading-relaxed md:text-4xl">
        Siap Mengabadikan Momen Anda?
    </h2>

    <p class="mx-auto mt-7 max-w-xl text-base leading-8 text-[#f8f0e3]">
        Masuk ke akun Anda untuk mulai menikmati layanan
        Studio Fotografi.
    </p>

    <a href="{{ route('login') }}"
       class="mt-10 inline-block rounded-full bg-white px-10 py-4 font-semibold text-[#947440] shadow-md transition hover:bg-[#f3ecdf] hover:shadow-lg">
        Login Sekarang
    </a>
</section>


    <!-- Footer -->
    <footer class="bg-[#493d30] px-8 py-10 text-center text-[#e9dfd0]">
        <p class="text-xl font-bold text-[#d4b77e]">
            Studio Fotografi
        </p>

        <p class="mt-3 text-sm text-[#c9bba7]">
            Mengabadikan Momen, Menyimpan Kenangan.
        </p>

        <div class="mx-auto my-5 h-px max-w-xs bg-[#74634e]"></div>

        <p class="text-sm text-[#c9bba7]">
            © {{ date('Y') }} Studio Fotografi. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
