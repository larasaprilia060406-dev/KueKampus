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
    <meta name="description" content="Jelajahi katalog kue dan makanan rumahan KueKampus.id.">
    <title>Katalog Produk | KueKampus.id</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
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

        body {
            margin: 0;
            background: var(--cream);
            color: var(--dark);
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--white);
            border-bottom: 1px solid var(--border);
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

        .logo span {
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

        /* HERO */
        .hero {
            background: var(--soft);
            padding: 55px 25px;
        }

        .hero-inner {
            max-width: 1150px;
            margin: auto;
        }

        .hero-label {
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 39px;
            line-height: 1.25;
            margin: 0 0 15px;
        }

        .hero p {
            max-width: 650px;
            color: var(--muted);
            font-size: 15px;
            margin: 0;
        }

        /* MAIN */
        main {
            max-width: 1200px;
            margin: auto;
            padding: 55px 25px 70px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-heading h2 {
            font-size: 27px;
            margin: 0 0 6px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .back-link {
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .back-link:hover {
            color: var(--light-brown);
        }

        /* PRODUCT GRID */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 23px;
            align-items: stretch;
        }

        .product-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(73, 53, 43, 0.10);
        }

        .product-image {
            width: 100%;
            height: 205px;
            overflow: hidden;
            background: var(--soft);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.04);
        }

        .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 13px;
        }

        .product-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 18px;
        }

        .product-category {
            color: var(--light-brown);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0 0 8px;
        }

        .product-name {
            min-height: 45px;
            font-size: 17px;
            line-height: 1.4;
            margin: 0 0 9px;
        }

        .product-description {
            height: 66px;
            overflow: hidden;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 15px;
        }

        .product-bottom {
            margin-top: auto;
            border-top: 1px solid #f0e5dc;
            padding-top: 14px;
        }

        .price-stock {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .product-price {
            color: var(--brown);
            font-size: 17px;
            font-weight: 700;
        }

        .product-stock {
            color: var(--muted);
            font-size: 12px;
        }

        /* BUTTON */
        .btn-cart {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 11px 12px;
            border: none;
            border-radius: 6px;
            background: var(--brown);
            color: var(--white);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-cart:hover {
            background: var(--dark);
        }

        .btn-disabled {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 11px 12px;
            border: none;
            border-radius: 6px;
            background: #e5ded8;
            color: #806d61;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: not-allowed;
        }

        /* EMPTY STATE */
        .empty-products {
            padding: 65px 20px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
            text-align: center;
        }

        .empty-products h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .empty-products p {
            color: var(--muted);
            font-size: 14px;
        }

        .empty-products a {
            display: inline-block;
            margin-top: 15px;
            color: var(--brown);
            font-size: 14px;
            font-weight: 700;
        }

        /* FOOTER */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 25px;
            text-align: center;
        }

        footer p {
            color: #e2d2c7;
            font-size: 12px;
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .products-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px 18px;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                padding: 42px 20px;
            }

            .hero h1 {
                font-size: 31px;
            }

            main {
                padding: 40px 20px 55px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-heading h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 520px) {
            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .product-image {
                height: 145px;
            }

            .product-info {
                padding: 12px;
            }

            .product-name {
                font-size: 15px;
                min-height: 42px;
            }

            .product-description {
                font-size: 12px;
                height: 60px;
            }

            .product-price {
                font-size: 14px;
            }

            .product-stock {
                font-size: 11px;
            }

            .btn-cart,
            .btn-disabled {
                font-size: 11px;
                padding: 10px 5px;
            }
        }

        @media (max-width: 360px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 210px;
            }
        }
    </style>
</head>

<body>

    @include('components.public-navbar')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-inner">
            <p class="hero-label">KUEKAMPUS.ID</p>

            <h1>
                {{ isset($category) ? 'Produk ' . $category->name : 'Katalog Produk' }}
            </h1>

            <p>
                Temukan berbagai pilihan kue dan makanan rumahan
                untuk menemani waktu santai, acara keluarga, hingga kegiatan kampus.
            </p>
        </div>
    </section>

    <!-- DAFTAR PRODUK -->
    <main>
        <div class="section-heading">
            <div>
                <h2>
                    {{ isset($category) ? 'Produk Kategori ' . $category->name : 'Semua Produk' }}
                </h2>

                <p>
                    Temukan pilihan produk favoritmu dari UMKM makanan rumahan.
                </p>
            </div>

            @if (isset($category))
                <a href="{{ route('produk.index') }}" class="back-link">
                    ← Lihat Semua Produk
                </a>
            @endif
        </div>

        @if ($products->isEmpty())
            <div class="empty-products">
                <h3>Belum Ada Produk</h3>

                <p>
                    Produk akan ditampilkan di sini setelah tersedia.
                </p>

                @if (isset($category))
                    <a href="{{ route('produk.index') }}">
                        Lihat Semua Produk →
                    </a>
                @endif
            </div>
        @else
            <div class="products-grid">
                @foreach ($products as $product)
                    <div class="product-card">

                        <!-- GAMBAR PRODUK -->
                        <div class="product-image">
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}">
                            @else
                                <div class="no-image">
                                    Gambar belum tersedia
                                </div>
                            @endif
                        </div>

                        <!-- INFORMASI PRODUK -->
                        <div class="product-info">

                            <p class="product-category">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </p>

                            <h3 class="product-name">
                                {{ $product->name }}
                            </h3>

                            <p class="product-description">
                                {{ $product->description ?? 'Belum ada deskripsi produk.' }}
                            </p>

                            <div class="product-bottom">

                                <div class="price-stock">
                                    <span class="product-price">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </span>

                                    <span class="product-stock">
                                        Stok: {{ $product->stock }}
                                    </span>
                                </div>

                                <!-- TOMBOL KERANJANG -->
                                @if ($product->stock > 0)

                                    @auth
                                        @if (auth()->user()->role !== 'admin')
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                @csrf

                                                <button type="submit" class="btn-cart">
                                                    Tambah ke Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" disabled class="btn-disabled">
                                                Khusus Pengunjung
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn-cart">
                                            Login untuk Membeli
                                        </a>
                                    @endauth

                                @else
                                    <button type="button" disabled class="btn-disabled">
                                        Stok Habis
                                    </button>
                                @endif

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; {{ date('Y') }} KueKampus.id. Mendukung UMKM makanan rumahan.
        </p>
    </footer>

</body>
</html>