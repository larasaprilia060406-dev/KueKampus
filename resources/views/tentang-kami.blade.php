<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-M7MRP8BGRY"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', 'G-M7MRP8BGRY');
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mengenal KueKampus.id, platform e-commerce makanan rumahan untuk mendukung UMKM.">
    <title>Tentang Kami | KueKampus.id</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#fffaf5] text-[#49352b]">

    @include('components.public-navbar')

    <!-- HERO -->
    <section class="bg-[#f7e8dc] px-5 py-14 md:px-8 md:py-16">
        <div class="mx-auto max-w-7xl">

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#a36d49]">
                KueKampus.id
            </p>

            <h1 class="mt-4 text-3xl font-bold leading-tight text-[#49352b] md:text-5xl">
                Tentang KueKampus.id
            </h1>

            <p class="mt-5 max-w-2xl text-sm leading-7 text-[#76533d] md:text-base">
                Mengenal lebih dekat platform produk makanan rumahan
                yang dikembangkan untuk mendukung UMKM melalui teknologi digital.
            </p>

        </div>
    </section>

    <!-- KONTEN -->
    <main class="mx-auto max-w-7xl px-5 py-12 md:px-8 md:py-16">

        <!-- Siapa Kami -->
        <section class="mb-6 rounded-2xl border border-[#eee4d8] bg-white p-6 shadow-sm md:p-8">

            <h2 class="text-2xl font-bold text-[#49352b]">
                Siapa Kami?
            </h2>

            <div class="mt-5 space-y-4 text-sm leading-7 text-[#765f50] md:text-base">

                <p>
                    KueKampus.id merupakan platform e-commerce yang dirancang
                    untuk membantu pelanggan menemukan berbagai pilihan kue
                    dan makanan rumahan dengan lebih mudah.
                </p>

                <p>
                    Melalui website ini, pelanggan dapat melihat katalog produk,
                    mengetahui harga, serta mengenal kategori makanan yang tersedia.
                    Platform ini juga dikembangkan sebagai bagian dari penerapan
                    teknologi informasi dalam mendukung kegiatan usaha UMKM makanan rumahan.
                </p>

            </div>

        </section>

        <!-- Tujuan Kami -->
        <section class="mb-6 rounded-2xl border border-[#eee4d8] bg-white p-6 shadow-sm md:p-8">

            <h2 class="text-2xl font-bold text-[#49352b]">
                Tujuan Kami
            </h2>

            <p class="mt-4 text-sm leading-7 text-[#765f50] md:text-base">
                Kami ingin menghadirkan pengalaman pencarian produk yang
                sederhana, informatif, dan mudah digunakan. KueKampus.id
                dikembangkan agar informasi produk dapat disajikan secara
                lebih terstruktur melalui sebuah platform digital.
            </p>

            <div class="mt-7 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="rounded-xl bg-[#f7e8dc] p-6">
                    <h3 class="text-lg font-bold text-[#49352b]">
                        Mudah Digunakan
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-[#765f50]">
                        Tampilan website sederhana agar pengunjung dapat
                        menemukan informasi produk dengan mudah.
                    </p>
                </div>

                <div class="rounded-xl bg-[#f7e8dc] p-6">
                    <h3 class="text-lg font-bold text-[#49352b]">
                        Informasi Jelas
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-[#765f50]">
                        Menampilkan nama produk, kategori, harga, dan stok
                        yang tersedia pada katalog.
                    </p>
                </div>

                <div class="rounded-xl bg-[#f7e8dc] p-6">
                    <h3 class="text-lg font-bold text-[#49352b]">
                        Mendukung UMKM
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-[#765f50]">
                        Memanfaatkan teknologi digital untuk membantu
                        penyajian informasi produk makanan rumahan.
                    </p>
                </div>

            </div>

        </section>

        <!-- Ajakan -->
        <section class="rounded-2xl bg-[#49352b] p-7 text-[#fffaf5] md:p-10">

            <h2 class="text-2xl font-bold">
                Jelajahi Produk Kami
            </h2>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-[#f5e7dc] md:text-base">
                Temukan berbagai pilihan kue dan makanan rumahan
                melalui katalog KueKampus.id.
            </p>

            <a href="{{ route('produk.index') }}"
                class="mt-6 inline-flex items-center justify-center rounded-lg bg-[#fffaf5] px-6 py-3 text-sm font-semibold text-[#49352b] transition hover:bg-[#f3d7c0]">
                Lihat Semua Produk
            </a>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="mt-10 border-t border-[#603d2b] bg-[#49352b] px-5 py-8 text-center">
        <p class="text-xs text-[#fffaf5]">
            &copy; {{ date('Y') }} KueKampus. Mendukung UMKM makanan rumahan.
        </p>
    </footer>

</body>
</html>