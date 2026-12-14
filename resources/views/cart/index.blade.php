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
    <title>Keranjang Belanja | KueKampus.id</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#fffaf5] text-[#49352b]">

    @include('components.public-navbar')

    <!-- KONTEN -->
    <main class="mx-auto min-h-[70vh] max-w-7xl px-5 py-10 md:px-8 md:py-14">

        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-widest text-[#b87543]">
                Pesanan Kamu
            </p>

            <h1 class="mt-2 text-3xl font-bold text-[#49352b]">
                Keranjang Belanja
            </h1>

            <p class="mt-3 text-sm text-[#8b7567]">
                Periksa kembali produk yang ingin kamu pesan.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-100 px-5 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-100 px-5 py-3 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if (count($cart) > 0)

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                <!-- DAFTAR PRODUK -->
                <div class="space-y-4 lg:col-span-2">

                    @foreach ($cart as $id => $item)

                        <div class="flex flex-col gap-5 rounded-2xl border border-[#eee4d8] bg-white p-5 shadow-sm sm:flex-row">

                            <!-- Gambar -->
                            <div class="h-32 w-full shrink-0 overflow-hidden rounded-xl bg-[#f7e8dc] sm:w-32">

                                @if ($item['image'])
                                    <img
                                        src="{{ asset('storage/' . $item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-sm text-[#a58b79]">
                                        Tidak ada gambar
                                    </div>
                                @endif

                            </div>

                            <!-- Informasi Produk -->
                            <div class="flex-1">

                                <h2 class="text-lg font-bold text-[#49352b]">
                                    {{ $item['name'] }}
                                </h2>

                                <p class="mt-2 font-bold text-[#80523a]">
                                    Rp{{ number_format($item['price'], 0, ',', '.') }}
                                </p>

                                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">

                                    <!-- Update Quantity -->
                                    <form action="{{ route('cart.update', $id) }}"
                                        method="POST"
                                        class="flex flex-wrap items-center gap-3">

                                        @csrf
                                        @method('PATCH')

                                        <label for="quantity-{{ $id }}" class="text-sm">
                                            Jumlah:
                                        </label>

                                        <input
                                            type="number"
                                            id="quantity-{{ $id }}"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            class="w-20 rounded-lg border border-[#d9c7b8] px-3 py-2">

                                        <button type="submit"
                                            class="text-sm font-semibold text-[#80523a] hover:underline">
                                            Perbarui
                                        </button>

                                    </form>

                                    <!-- Hapus Produk -->
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="text-sm font-medium text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                            <!-- Subtotal -->
                            <div class="sm:text-right">
                                <p class="text-sm text-[#8b7567]">Subtotal</p>

                                <p class="text-lg font-bold text-[#49352b]">
                                    Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </p>
                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- RINGKASAN BELANJA -->
                <div class="h-fit rounded-2xl border border-[#eee4d8] bg-white p-6 shadow-sm">

                    <h2 class="mb-5 text-xl font-bold text-[#49352b]">
                        Ringkasan Belanja
                    </h2>

                    @php
                        $total = 0;

                        foreach ($cart as $item) {
                            $total += $item['price'] * $item['quantity'];
                        }
                    @endphp

                    <div class="mb-4 flex justify-between text-sm">
                        <span class="text-[#765f50]">Total Produk</span>
                        <span>{{ array_sum(array_column($cart, 'quantity')) }} item</span>
                    </div>

                    <div class="flex justify-between gap-3 border-t border-[#eee4d8] pt-4">
                        <span class="font-semibold">Total Harga</span>

                        <span class="text-xl font-bold text-[#80523a]">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="mt-6 block w-full rounded-lg bg-[#80523a] py-3 text-center font-semibold text-white transition hover:bg-[#49352b]">
                        Lanjut ke Checkout
                    </a>

                    <p class="mt-3 text-center text-xs text-[#a58b79]">
                        Periksa kembali pesanan sebelum melanjutkan.
                    </p>

                </div>

            </div>

        @else

            <!-- KERANJANG KOSONG -->
            <div class="rounded-2xl border border-[#eee4d8] bg-white px-6 py-16 text-center shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#f7e8dc]">
                    <span class="text-2xl font-bold text-[#80523a]">K</span>
                </div>

                <h2 class="mt-5 text-xl font-bold text-[#49352b]">
                    Keranjang Belanja Masih Kosong
                </h2>

                <p class="mt-3 text-sm text-[#8b7567]">
                    Yuk, pilih kue favoritmu dan tambahkan ke keranjang.
                </p>

                <a href="{{ route('produk.index') }}"
                    class="mt-6 inline-flex rounded-lg bg-[#80523a] px-6 py-3 font-semibold text-white transition hover:bg-[#49352b]">
                    Mulai Belanja
                </a>

            </div>

        @endif

    </main>

    <!-- FOOTER -->
    <footer class="mt-10 border-t border-[#603d2b] bg-[#49352b] px-5 py-8 text-center">
        <p class="text-xs text-[#fffaf5]">
            &copy; {{ date('Y') }} KueKampus. Mendukung UMKM makanan rumahan.
        </p>
    </footer>

</body>
</html>