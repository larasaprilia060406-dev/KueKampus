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
    <meta name="description" content="KueKampus.id menyediakan berbagai pilihan kue dan makanan rumahan dari UMKM lokal.">
    <title>KueKampus.id - Kue dan Makanan Rumahan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --cream: #fffaf5;
            --dark: #49352b;
            --brown: #75452e;
            --light-brown: #c98f69;
            --soft: #f8e8dc;
            --muted: #806d61;
            --border: #eadbd0;
            --white: #ffffff;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--dark);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        header {
            width: 100%;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            max-width: 1200px;
            margin: auto;
            padding: 17px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .logo {
            color: var(--dark);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .logo-dot {
            color: var(--light-brown);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }

        nav a:hover,
        nav a.active {
            color: var(--light-brown);
        }

        .nav-login {
            background: var(--brown);
            color: var(--white) !important;
            padding: 10px 19px;
            border-radius: 5px;
        }

        .nav-login:hover {
            background: var(--dark);
        }

        .profile-link {
            display: flex;
            align-items: center;
        }

        /* HERO */
        .hero {
            background: var(--soft);
            padding: 75px 25px;
        }

        .hero-container {
            max-width: 1150px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 55px;
        }

        .hero-content {
            flex: 1;
            max-width: 560px;
        }

        .hero-label {
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-size: 46px;
            line-height: 1.2;
            margin-bottom: 20px;
            color: var(--dark);
        }

        .hero-description {
            color: var(--muted);
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 490px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--brown);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--dark);
        }

        .btn-outline {
            border: 1px solid var(--brown);
            color: var(--brown);
        }

        .btn-outline:hover {
            background: var(--white);
        }

        .hero-image-wrapper {
            flex: 1;
            max-width: 490px;
        }

        .hero-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            box-shadow: 0 12px 30px rgba(73, 53, 43, 0.12);
        }

        /* GENERAL SECTION */
        .section {
            max-width: 1200px;
            margin: auto;
            padding: 65px 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-title {
            font-size: 29px;
            line-height: 1.3;
            margin-bottom: 7px;
        }

        .section-desc {
            color: var(--muted);
            font-size: 14px;
        }

        .text-link {
            color: var(--brown);
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .text-link:hover {
            color: var(--light-brown);
        }

        /* PRODUCT */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 23px;
        }

        .product-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(73, 53, 43, 0.10);
        }

        .product-card img {
            width: 100%;
            height: 205px;
            object-fit: cover;
            display: block;
            background: var(--soft);
        }

        .product-no-image {
            height: 205px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--soft);
            color: var(--muted);
            font-size: 13px;
        }

        .product-info {
            padding: 17px;
        }

        .product-info h3 {
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 7px;
            min-height: 44px;
        }

        .product-category {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .product-price {
            color: var(--brown);
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .product-stock {
            border-top: 1px solid #f0e5dc;
            padding-top: 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-products {
            grid-column: 1 / -1;
            padding: 35px;
            text-align: center;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
        }

        /* CATEGORY */
        .category-section {
            background: #f8eee6;
        }

        .category-inner {
            max-width: 1200px;
            margin: auto;
            padding: 60px 25px;
            text-align: center;
        }

        .category-inner .section-desc {
            margin-bottom: 28px;
        }

        .category-content {
            max-width: 700px;
            margin: auto;
            padding: 30px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .category-content p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* ABOUT */
        .about-box {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 35px;
        }

        .about-box h2 {
            font-size: 27px;
            margin-bottom: 13px;
        }

        .about-box p {
            color: var(--muted);
            font-size: 15px;
            max-width: 850px;
            margin-bottom: 20px;
        }

        /* FOOTER */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 35px 25px 20px;
        }

        .footer-container {
            max-width: 1150px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
            padding-bottom: 25px;
        }

        .footer-brand {
            max-width: 400px;
        }

        .footer-brand h3 {
            font-size: 22px;
            margin-bottom: 9px;
        }

        .footer-brand p {
            color: #e2d2c7;
            font-size: 13px;
        }

        .footer-links h4 {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .footer-links a {
            display: block;
            color: #e2d2c7;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .footer-links a:hover {
            color: var(--light-brown);
        }

        .copyright {
            max-width: 1150px;
            margin: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.18);
            text-align: center;
            color: #e2d2c7;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero h1 {
                font-size: 37px;
            }

            .hero-container {
                gap: 30px;
            }

            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px 18px;
            }

            nav {
                justify-content: center;
                flex-wrap: wrap;
                gap: 13px 18px;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                padding: 45px 20px;
            }

            .hero-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-image-wrapper {
                width: 100%;
                max-width: none;
            }

            .hero-image {
                height: 240px;
            }

            .section {
                padding: 45px 20px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-title {
                font-size: 25px;
            }

            .category-inner {
                padding: 45px 20px;
            }

            .about-box {
                padding: 25px;
            }
        }

        @media (max-width: 430px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-card img,
            .product-no-image {
                height: 230px;
            }

            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    @include('components.public-navbar')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <p class="hero-label">KUE RUMAHAN, DIBUAT DENGAN SEPENUH HATI</p>

                <h1>Temukan Kue Favoritmu di KueKampus.id</h1>

                <p class="hero-description">
                    Berbagai pilihan kue dan makanan rumahan untuk menemani
                    waktu santai, acara keluarga, hingga kegiatan kampus.
                    Temukan produk favoritmu dengan mudah.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('produk.index') }}" class="btn btn-primary">
                        Lihat Produk
                    </a>

                    <a href="{{ route('kategori.index') }}" class="btn btn-outline">
                        Jelajahi Kategori
                    </a>
                </div>
            </div>

            <div class="hero-image-wrapper">
                <img
                    class="hero-image"
                    src="https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&w=1000&q=85"
                    alt="Aneka kue dan cupcake">
            </div>
        </div>
    </section>

    <!-- PRODUK -->
    <section class="section" id="produk">
        <div class="section-heading">
            <div>
                <h2 class="section-title">Produk Kami</h2>
                <p class="section-desc">
                    Temukan berbagai pilihan kue dan makanan rumahan.
                </p>
            </div>

            <a href="{{ route('produk.index') }}" class="text-link">
                Lihat Semua Produk →
            </a>
        </div>

        <div class="products-grid">
            @forelse ($products as $product)
                <div class="product-card">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}">
                    @else
                        <div class="product-no-image">
                            Gambar belum tersedia
                        </div>
                    @endif

                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>

                        <p class="product-category">
                            {{ $product->category->name ?? 'Tanpa kategori' }}
                        </p>

                        <p class="product-price">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="product-stock">
                            Stok: {{ $product->stock }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="empty-products">
                    Belum ada produk yang tersedia saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- KATEGORI -->
    <section class="category-section" id="kategori">
        <div class="category-inner">
            <h2 class="section-title">Jelajahi Kategori</h2>

            <p class="section-desc">
                Temukan produk berdasarkan kategori makanan yang kamu cari.
            </p>

            <div class="category-content">
                <p>
                    Mulai dari aneka kue basah, kue kering, cake, hingga
                    berbagai makanan rumahan. Jelajahi kategori untuk
                    menemukan pilihan produk yang sesuai.
                </p>

                <a href="{{ route('kategori.index') }}" class="btn btn-primary">
                    Lihat Semua Kategori
                </a>
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section class="section" id="tentang">
        <div class="about-box">
            <h2>Tentang KueKampus.id</h2>

            <p>
                KueKampus.id merupakan platform e-commerce yang dikembangkan
                untuk membantu UMKM makanan rumahan memperkenalkan dan
                memasarkan produknya secara online. Melalui platform ini,
                pelanggan dapat melihat berbagai pilihan produk dan melakukan
                pemesanan dengan lebih mudah.
            </p>

            <a href="{{ route('tentang-kami') }}" class="text-link">
                Selengkapnya tentang kami →
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-container">
            <div class="footer-brand">
                <h3>KueKampus.id</h3>
                <p>
                    Platform untuk menemukan berbagai pilihan kue dan
                    makanan rumahan dari UMKM lokal.
                </p>
            </div>

            <div class="footer-links">
                <h4>Navigasi</h4>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('produk.index') }}">Produk</a>
                <a href="{{ route('kategori.index') }}">Kategori</a>
                <a href="{{ route('tentang-kami') }}">Tentang Kami</a>
            </div>
        </div>

        <div class="copyright">
            &copy; {{ date('Y') }} KueKampus.id. Mendukung UMKM makanan rumahan.
        </div>
    </footer>

</body>
</html>