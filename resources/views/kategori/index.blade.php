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
    <meta name="description" content="Jelajahi berbagai kategori kue dan makanan rumahan di KueKampus.id.">
    <title>Kategori Produk | KueKampus.id</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#fffaf5] text-[#49352b]">

    @include('components.public-navbar')

    <!-- Hero -->
    <section class="bg-[#f7e8dc] px-5 py-14 md:px-8 md:py-20">
        <div class="mx-auto max-w-7xl">

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#a36d49]">
                Pilihan untukmu
            </p>

            <h1 class="mt-4 text-3xl font-bold leading-tight text-[#49352b] md:text-5xl">
                Temukan Kategori Favoritmu
            </h1>

            <p class="mt-5 max-w-2xl text-sm leading-7 text-[#76533d] md:text-base">
                Jelajahi berbagai kategori kue dan makanan rumahan.
                Temukan beragam pilihan yang cocok untuk menemani aktivitas dan waktu santaimu.
            </p>

            <a href="{{ route('produk.index') }}"
                class="mt-7 inline-flex items-center justify-center rounded-lg bg-[#80523a] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#603d2b]">
                Jelajahi Semua Produk
            </a>

        </div>
    </section>

    <!-- Daftar Kategori -->
    <main class="mx-auto max-w-7xl px-5 py-12 md:px-8 md:py-16">

        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#b87543]">
                    Koleksi KueKampus
                </p>

                <h2 class="mt-2 text-2xl font-bold text-[#49352b] md:text-3xl">
                    Semua Kategori
                </h2>

                <p class="mt-2 text-sm text-[#8b7464]">
                    Pilih kategori untuk melihat produk yang tersedia.
                </p>
            </div>

            <div class="text-sm text-[#8b7464]">
                <span class="font-bold text-[#80523a]">{{ $categories->count() }}</span>
                kategori tersedia
            </div>

        </div>

        @if ($categories->isEmpty())

        <!-- Empty State -->
        <div class="rounded-2xl border border-[#eee0d3] bg-white px-6 py-16 text-center shadow-sm">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#f7e8dc]">
                <span class="text-2xl font-bold text-[#80523a]">K</span>
            </div>

            <h3 class="mt-5 text-xl font-bold text-[#49352b]">
                Belum Ada Kategori
            </h3>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#8b7464]">
                Saat ini belum ada kategori produk yang tersedia.
                Silakan kunjungi kembali halaman ini nanti.
            </p>

            <a href="{{ route('produk.index') }}"
                class="mt-6 inline-flex rounded-lg bg-[#80523a] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#603d2b]">
                Lihat Produk
            </a>

        </div>

        @else

        <!-- Category Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @foreach ($categories as $category)

            <article
                class="group flex h-full flex-col rounded-2xl border border-[#eee4d8] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#d9b69b] hover:shadow-lg">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#f7e8dc] transition group-hover:bg-[#efd7c4]">
                    <span class="text-lg font-bold text-[#80523a]">
                        {{ strtoupper(substr($category->name, 0, 1)) }}
                    </span>
                </div>

                <p class="mt-5 text-xs font-semibold uppercase tracking-wider text-[#b87543]">
                    Kategori KueKampus
                </p>

                <h3 class="mt-2 text-xl font-bold text-[#49352b]">
                    {{ $category->name }}
                </h3>

                <p class="mt-3 flex-grow text-sm leading-7 text-[#8b7464]">
                    {{ $category->description ?? 'Jelajahi pilihan produk dalam kategori ini.' }}
                </p>

                <a href="{{ route('produk.kategori', $category->id) }}"
                    class="mt-6 flex h-11 w-full items-center justify-center rounded-lg bg-[#80523a] text-sm font-semibold text-white transition hover:bg-[#603d2b]">
                    Lihat Produk
                </a>

            </article>

            @endforeach

        </div>

        @endif

    </main>

    <!-- Footer -->
    <footer class="mt-10 border-t border-[#603d2b] bg-[#49352b] px-5 py-8 text-center">
        <p class="text-xs text-[#fffaf5]">
            &copy; {{ date('Y') }} KueKampus. Mendukung UMKM makanan rumahan.
        </p>
    </footer>

</body>

</html>