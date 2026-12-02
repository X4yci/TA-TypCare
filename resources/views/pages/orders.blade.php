<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Orders &amp; Checkout — TYP Herbal Drink</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via Vite or CDN -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        html, body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #faf8f4;
            color: #1e1e1c;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            overflow-x: hidden;
        }
        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="min-h-dvh flex flex-col bg-[#faf8f4] text-[#1e1e1c] antialiased selection:bg-[#2b6346] selection:text-white">

    @php
        $currentUser = session('auth_user');
        $fullName = $currentUser['name'] ?? 'Rinaldi Mulya Putra';
        $customerPhone = $currentUser['no_whatsapp'] ?? '0812 3456 7890';
        $customerAddress = $currentUser['alamat'] ?? 'Jl. Soekarno Hatta No. 18 Kota Malang, Jawa Timur 57148';
    @endphp

    <div class="flex-1 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10 py-4 xl:py-5 flex flex-col justify-between">
        <div>
            <!-- Floating Pill Header Navbar -->
            <header class="w-full bg-white rounded-full border border-[#ebe6dc] px-6 sm:px-8 py-2.5 xl:py-3 flex items-center justify-between shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
                <!-- Left: Logo -->
                <a href="{{ route('home') }}" class="inline-flex items-center focus:outline-none">
                    <img
                        src="{{ asset('image/image.png') }}"
                        alt="TYP Herbal Drink"
                        class="h-10 sm:h-11 xl:h-12 w-auto object-contain mix-blend-multiply -ml-1"
                    >
                </a>

                <!-- Center: Navigation Links -->
                <nav class="hidden md:flex items-center gap-1 lg:gap-3 text-xs">
                    <a
                        href="{{ route('introduction') }}"
                        class="text-[#5c5953] hover:text-[#1e1e1c] font-medium px-4 py-2 rounded-full transition"
                    >
                        Introduction
                    </a>
                    <a
                        href="{{ route('beranda') }}"
                        class="text-[#5c5953] hover:text-[#1e1e1c] font-medium px-4 py-2 rounded-full transition"
                    >
                        Home
                    </a>
                    <a
                        href="{{ route('products') }}"
                        class="text-[#5c5953] hover:text-[#1e1e1c] font-medium px-4 py-2 rounded-full transition"
                    >
                        Products
                    </a>
                    <a
                        href="{{ route('orders') }}"
                        class="bg-[#e3ece6] text-[#1f5135] font-bold px-5 py-2 rounded-full transition"
                    >
                        Orders
                    </a>
                </nav>

                <!-- Right: Interactive User Profile Dropdown & Bag Icon -->
                @include('partials.user-dropdown')
            </header>

            <!-- Page Heading & Back to Shop Link -->
            <div class="mt-5 xl:mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
                <h1 class="text-[26px] sm:text-[31px] xl:text-[34px] font-bold text-[#143d23] tracking-tight leading-tight">
                    Satu langkah menuju kesehatan.
                </h1>
                <a
                    href="{{ route('products') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3b423c] hover:text-[#143d23] transition self-start sm:self-center"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Lanjut belanja</span>
                </a>
            </div>

            <!-- Main 2-Column Checkout Layout -->
            <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Left Column: Keranjang belanja, Alamat pengiriman, Metode pembayaran -->
                <div class="lg:col-span-8 space-y-4">
                    <!-- Card 1: Keranjang belanja -->
                    <section class="bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-[15.5px] font-bold text-[#18221b]">Keranjang belanja</h2>
                            <span id="order-cart-header-meta" class="text-xs text-[#8c867c]">0 produk · 0 botol</span>
                        </div>

                        <div id="order-cart-items-container" class="mt-4 divide-y divide-[#efebe2]">
                            <!-- Populated dynamically from localStorage typ_herbal_cart -->
                        </div>
                    </section>

                    <!-- Card 2: Alamat pengiriman -->
                    <section class="bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center gap-2 text-[15.5px] font-bold text-[#18221b]">
                            <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <h2>Alamat pengiriman</h2>
                        </div>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="order-recipient-name" class="block text-xs font-semibold text-[#3b3935] mb-1.5">Nama penerima</label>
                                <input
                                    type="text"
                                    id="order-recipient-name"
                                    value="{{ $fullName }}"
                                    class="w-full bg-[#faf9f6] border border-[#e6e2d8] rounded-xl px-3.5 py-2.5 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346] focus:bg-white transition"
                                >
                            </div>
                            <div>
                                <label for="order-recipient-phone" class="block text-xs font-semibold text-[#3b3935] mb-1.5">Nomor telepon</label>
                                <input
                                    type="text"
                                    id="order-recipient-phone"
                                    value="{{ $customerPhone }}"
                                    class="w-full bg-[#faf9f6] border border-[#e6e2d8] rounded-xl px-3.5 py-2.5 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346] focus:bg-white transition"
                                >
                            </div>
                        </div>

                        <div class="mt-3.5">
                            <label for="order-recipient-address" class="block text-xs font-semibold text-[#3b3935] mb-1.5">Alamat pengiriman lengkap</label>
                            <input
                                type="text"
                                id="order-recipient-address"
                                value="{{ $customerAddress }}"
                                class="w-full bg-[#faf9f6] border border-[#e6e2d8] rounded-xl px-3.5 py-2.5 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346] focus:bg-white transition"
                            >
                        </div>

                        <!-- Shipping Selector Box -->
                        <div class="mt-4 relative">
                            <button
                                type="button"
                                onclick="toggleShippingOptions()"
                                class="w-full border border-[#2b6346] bg-[#f3f7f4] hover:bg-[#ebf3ed] rounded-xl px-4 py-3 flex items-center justify-between gap-3 text-left transition cursor-pointer"
                            >
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-[#1e4930] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="3" width="15" height="13"></rect>
                                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                    </svg>
                                    <div>
                                        <p id="shipping-label-title" class="text-xs font-bold text-[#143d23]">Pengiriman Reguler</p>
                                        <p id="shipping-label-sub" class="text-[11px] text-[#6d7c72] mt-0.5">Dikirim dari Kota Malang</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span id="shipping-label-cost" class="text-xs font-bold text-[#143d23]">Rp10.000</span>
                                    <svg id="shipping-chevron" class="w-4 h-4 text-[#3b5243] transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </div>
                            </button>

                            <div id="shipping-options-menu" class="hidden mt-2 bg-white border border-[#e6e2d8] rounded-xl shadow-md overflow-hidden text-xs">
                                <button
                                    type="button"
                                    onclick="selectShippingMethod('Reguler', 10000, 'Dikirim dari Kota Malang')"
                                    class="w-full px-4 py-3 text-left hover:bg-[#f3f7f4] flex items-center justify-between transition cursor-pointer"
                                >
                                    <div>
                                        <p class="font-bold text-[#18221b]">Pengiriman Reguler</p>
                                        <p class="text-[11px] text-[#7c766d]">Dikirim dari Kota Malang · Estimasi 1 hari</p>
                                    </div>
                                    <span class="font-bold text-[#1f5135]">Rp10.000</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="selectShippingMethod('Instan Sejuk', 18000, 'Kurir instan khusus suhu sejuk 16°C')"
                                    class="w-full px-4 py-3 text-left hover:bg-[#f3f7f4] border-t border-[#efebe2] flex items-center justify-between transition cursor-pointer"
                                >
                                    <div>
                                        <p class="font-bold text-[#18221b]">Pengiriman Instan Sejuk</p>
                                        <p class="text-[11px] text-[#7c766d]">Kurir instan khusus suhu sejuk 16&deg;C · 1–3 jam</p>
                                    </div>
                                    <span class="font-bold text-[#1f5135]">Rp18.000</span>
                                </button>
                            </div>
                        </div>
                    </section>

                    <!-- Card 3: Metode pembayaran -->
                    <section class="bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center gap-2 text-[15.5px] font-bold text-[#18221b]">
                            <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                            <h2>Metode pembayaran</h2>
                        </div>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <!-- Transfer Bank -->
                            <button
                                type="button"
                                data-payment="Transfer Bank"
                                onclick="selectPaymentMethod('Transfer Bank')"
                                class="payment-method-btn border border-[#e6e2d8] bg-white hover:border-[#2b6346]/60 rounded-xl px-4 py-3.5 flex items-center justify-between gap-2 transition cursor-pointer"
                            >
                                <span class="flex items-center gap-2.5 font-semibold text-[#3b3935]">
                                    <svg class="w-4 h-4 text-[#5c5852]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 21h18"></path>
                                        <path d="M3 10h18"></path>
                                        <path d="M5 6l7-3 7 3"></path>
                                        <path d="M4 10v11"></path>
                                        <path d="M20 10v11"></path>
                                        <path d="M8 14v3"></path>
                                        <path d="M12 14v3"></path>
                                        <path d="M16 14v3"></path>
                                    </svg>
                                    <span>Transfer Bank</span>
                                </span>
                                <span class="payment-radio w-4 h-4 rounded-full border-2 border-[#dedad0] flex items-center justify-center shrink-0"></span>
                            </button>

                            <!-- QRIS / E-Wallet (Default Active) -->
                            <button
                                type="button"
                                data-payment="QRIS / E-Wallet"
                                onclick="selectPaymentMethod('QRIS / E-Wallet')"
                                class="payment-method-btn border-[1.5px] border-[#1e4930] bg-[#f3f7f4] rounded-xl px-4 py-3.5 flex items-center justify-between gap-2 transition cursor-pointer"
                            >
                                <span class="flex items-center gap-2.5 font-bold text-[#143d23]">
                                    <svg class="w-4 h-4 text-[#1e4930]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                        <path d="M14 14h3v3h-3z"></path>
                                        <path d="M18 18h3v3h-3z"></path>
                                    </svg>
                                    <span>QRIS / E-Wallet</span>
                                </span>
                                <span class="payment-radio w-4 h-4 rounded-full border-[5px] border-[#1e4930] bg-white shrink-0"></span>
                            </button>

                            <!-- COD -->
                            <button
                                type="button"
                                data-payment="COD"
                                onclick="selectPaymentMethod('COD')"
                                class="payment-method-btn border border-[#e6e2d8] bg-white hover:border-[#2b6346]/60 rounded-xl px-4 py-3.5 flex items-center justify-between gap-2 transition cursor-pointer"
                            >
                                <span class="flex items-center gap-2.5 font-semibold text-[#3b3935]">
                                    <svg class="w-4 h-4 text-[#5c5852]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                        <circle cx="12" cy="12" r="2"></circle>
                                        <path d="M6 12h.01M18 12h.01"></path>
                                    </svg>
                                    <span>COD</span>
                                </span>
                                <span class="payment-radio w-4 h-4 rounded-full border-2 border-[#dedad0] flex items-center justify-center shrink-0"></span>
                            </button>
                        </div>

                        <p id="payment-method-hint" class="mt-3 text-[11px] text-[#7c766d]">
                            Kode QR dan petunjuk pembayaran akan tersedia setelah pesanan dikonfirmasi.
                        </p>
                    </section>
                </div>

                <!-- Right Column: Ringkasan pesanan + FEFO Note + Help -->
                <div class="lg:col-span-4 space-y-3.5">
                    <!-- Summary Card -->
                    <aside class="bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <h2 class="text-[18px] font-bold text-[#18221b]">Ringkasan pesanan</h2>
                        <p id="summary-subtitle" class="text-xs text-[#7c766d] mt-0.5">0 produk · 0 botol jamu pilihanmu</p>

                        <!-- Itemized Summary Rows -->
                        <div id="summary-items-list" class="mt-4 pt-4 border-t border-[#efebe2] space-y-2 text-xs">
                            <!-- Populated by JS -->
                        </div>

                        <!-- Subtotal & Shipping Rows -->
                        <div class="mt-4 pt-3.5 border-t border-[#efebe2] space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-3">
                                <span id="summary-subtotal-label" class="text-[#7c766d]">Subtotal · 0 botol</span>
                                <span id="summary-subtotal-value" class="font-bold text-[#18221b]">Rp0</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span id="summary-shipping-label" class="text-[#7c766d]">Ongkir · Reguler</span>
                                <span id="summary-shipping-value" class="font-bold text-[#18221b]">Rp0</span>
                            </div>
                        </div>

                        <!-- Total Bayar -->
                        <div class="mt-4 pt-4 border-t border-[#efebe2] flex items-baseline justify-between gap-3">
                            <span class="text-[14px] font-bold text-[#18221b]">Total bayar</span>
                            <span id="summary-grand-total" class="text-[22px] sm:text-[24px] font-bold text-[#18221b] tracking-tight">Rp0</span>
                        </div>

                        <!-- Inline feedback if trying to submit empty cart -->
                        <p id="order-page-error" class="hidden mt-3 text-[11.5px] font-semibold text-[#b42323]"></p>

                        <!-- Konfirmasi Pesanan CTA -->
                        <button
                            type="button"
                            id="confirm-order-page-btn"
                            onclick="submitOrderCheckout()"
                            class="mt-4 w-full bg-[#1e4930] hover:bg-[#163824] text-white font-semibold text-xs py-3.5 px-5 rounded-xl inline-flex items-center justify-center gap-2 transition cursor-pointer shadow-xs"
                        >
                            <span>Konfirmasi Pesanan</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>

                        <p class="mt-3 text-center text-[10.5px] text-[#8c867c] leading-relaxed">
                            Dengan melanjutkan, kamu menyetujui Syarat &amp; Ketentuan pemesanan TYP HERBAL DRINK.
                        </p>
                    </aside>

                    <!-- FEFO Policy Box -->
                    <div class="bg-[#eef3ef] border border-[#dfe9e1] rounded-2xl p-4 flex items-start gap-3 text-[11.5px] text-[#3b5243] leading-relaxed">
                        <svg class="w-4 h-4 text-[#1e4930] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                        <span>
                            Hanya stok dengan kedaluwarsa lebih dari 3 hari. Alokasi batch mengikuti FEFO saat pesanan disiapkan.
                        </span>
                    </div>

                    <!-- Help Link -->
                    <div class="text-center pt-1">
                        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 text-xs text-[#7c766d] hover:text-[#1e4930] transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <span>Butuh bantuan? Hubungi kami</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <footer class="mt-7 xl:mt-9 pt-3.5 border-t border-[#e8e2d7] flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px]">
            <div class="text-[#8c867c]">&copy; 2026 TYP Herbal Drink</div>
            <div class="text-[#8c867c]">Segar tersimpan. Takaran tepat. Ritual siap dilanjutkan.</div>
            <div class="font-bold uppercase tracking-[0.05em] text-[#24583c]">BERAKAR DI INDONESIA</div>
        </footer>
    </div>

    <!-- Modal Instruksi Pembayaran Setelah Konfirmasi Pesanan -->
    <div id="checkout-done-modal" onclick="if(event.target === this) closeCheckoutDoneModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[520px] p-7 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.07em] text-[#24583c]">PESANAN DIKONFIRMASI</p>
                    <h3 class="text-2xl font-bold text-[#143d23] mt-0.5">Terima kasih atas pesananmu!</h3>
                </div>
                <button type="button" onclick="closeCheckoutDoneModal()" class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-xs px-4 py-2 rounded-xl cursor-pointer">
                    Tutup
                </button>
            </div>

            <div id="checkout-done-details" class="mt-4 bg-[#f3f6f3] rounded-2xl p-4 space-y-2 text-xs">
                <!-- Populated by JS -->
            </div>

            <div class="mt-5 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('products') }}" class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-semibold text-xs py-3 px-5 rounded-xl text-center transition">
                    Lanjut Belanja
                </a>
                <a href="{{ route('my-orders') }}" class="flex-1 bg-[#1e4930] hover:bg-[#163824] text-white font-semibold text-xs py-3 px-5 rounded-xl text-center transition">
                    Lihat Pesanan Saya
                </a>
            </div>
        </div>
    </div>

    <script>
        const ASSET_IMAGE_BASE = "{{ asset('image') }}/";
        let selectedShippingName = 'Reguler';
        let selectedShippingCost = 10000;
        let selectedPaymentMethod = 'QRIS / E-Wallet';

        function formatRpCompact(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        }

        function getCartItems() {
            try {
                return JSON.parse(localStorage.getItem('typ_herbal_cart') || '[]');
            } catch (e) {
                return [];
            }
        }

        function saveCartItems(items) {
            localStorage.setItem('typ_herbal_cart', JSON.stringify(items));
            if (typeof refreshNavbarCartUI === 'function') {
                refreshNavbarCartUI();
            }
        }

        function renderOrdersPage() {
            const cart = getCartItems();
            const container = document.getElementById('order-cart-items-container');
            const summaryList = document.getElementById('summary-items-list');
            const headerMeta = document.getElementById('order-cart-header-meta');
            const summarySub = document.getElementById('summary-subtitle');

            const totalProducts = cart.length;
            const totalBottles = cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
            const subtotal = cart.reduce((sum, item) => sum + (Number(item.qty || 0) * Number(item.price_num || 0)), 0);
            const shippingFee = totalBottles > 0 ? selectedShippingCost : 0;
            const grandTotal = subtotal + shippingFee;

            headerMeta.textContent = `${totalProducts} produk · ${totalBottles} botol`;
            summarySub.textContent = totalBottles > 0
                ? `${totalProducts} produk · ${totalBottles} botol jamu pilihanmu`
                : 'Belum ada item di keranjang belanja';

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="py-8 text-center">
                        <p class="text-xs text-[#7c766d]">Keranjang belanja kamu masih kosong.</p>
                        <a href="{{ route('products') }}" class="mt-3 inline-flex items-center gap-2 rounded-full bg-[#2b6346] hover:bg-[#214e36] text-white text-xs font-semibold px-5 py-2.5 transition">
                            Pilih Jamu di Produk
                        </a>
                    </div>
                `;
                summaryList.innerHTML = `
                    <div class="text-xs text-[#8c867c]">Belum ada item dipilih</div>
                `;
            } else {
                container.innerHTML = cart.map((item, idx) => {
                    const lineTotal = Number(item.qty) * Number(item.price_num);
                    return `
                        <div class="py-4 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#f4efe6] border border-[#ebe6dc] shrink-0">
                                    <img
                                        src="${ASSET_IMAGE_BASE + item.image}"
                                        alt="${item.name}"
                                        class="w-full h-full object-cover ${item.position || 'object-center'}"
                                    >
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-[14.5px] font-bold text-[#18221b] truncate">${item.name}</h3>
                                    <p class="text-[11.5px] text-[#7c766d] mt-0.5">${item.volume || '250 ml'} · ${formatRpCompact(item.price_num)} / botol</p>
                                    <p class="text-[11px] font-semibold text-[#1f5135] mt-1">Stok layak jual: 24 botol</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                <div class="inline-flex items-center border border-[#e5e1d8] rounded-xl px-2 py-1.5 gap-3 bg-white">
                                    <button
                                        type="button"
                                        onclick="changeOrderPageItemQty(${idx}, -1)"
                                        aria-label="Kurangi jumlah"
                                        class="w-6 h-6 rounded-lg hover:bg-[#f4f2ec] text-[#4a4f47] font-bold flex items-center justify-center transition cursor-pointer"
                                    >&minus;</button>
                                    <span class="text-xs font-bold text-[#18221b] min-w-[20px] text-center">${item.qty}</span>
                                    <button
                                        type="button"
                                        onclick="changeOrderPageItemQty(${idx}, 1)"
                                        aria-label="Tambah jumlah"
                                        class="w-6 h-6 rounded-lg hover:bg-[#f4f2ec] text-[#4a4f47] font-bold flex items-center justify-center transition cursor-pointer"
                                    >+</button>
                                </div>

                                <span class="text-[14.5px] font-bold text-[#18221b] min-w-[82px] text-right">
                                    ${formatRpCompact(lineTotal)}
                                </span>

                                <button
                                    type="button"
                                    onclick="removeOrderPageItem(${idx})"
                                    aria-label="Hapus item"
                                    class="text-[#9a948a] hover:text-[#c53030] p-1.5 rounded-lg hover:bg-[#fdf0f0] transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                        <path d="M10 11v6"></path>
                                        <path d="M14 11v6"></path>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');

                summaryList.innerHTML = cart.map(item => `
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[#5c5852]">${item.name} &times; ${item.qty}</span>
                        <span class="font-bold text-[#18221b]">${formatRpCompact(Number(item.qty) * Number(item.price_num))}</span>
                    </div>
                `).join('');
            }

            document.getElementById('summary-subtotal-label').textContent = `Subtotal · ${totalBottles} botol`;
            document.getElementById('summary-subtotal-value').textContent = formatRpCompact(subtotal);
            document.getElementById('summary-shipping-label').textContent = `Ongkir · ${selectedShippingName}`;
            document.getElementById('summary-shipping-value').textContent = formatRpCompact(shippingFee);
            document.getElementById('summary-grand-total').textContent = formatRpCompact(grandTotal);
        }

        function changeOrderPageItemQty(index, delta) {
            const cart = getCartItems();
            if (!cart[index]) return;
            cart[index].qty = Number(cart[index].qty) + delta;
            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            saveCartItems(cart);
            renderOrdersPage();
        }

        function removeOrderPageItem(index) {
            const cart = getCartItems();
            if (!cart[index]) return;
            cart.splice(index, 1);
            saveCartItems(cart);
            renderOrdersPage();
        }

        function toggleShippingOptions() {
            const menu = document.getElementById('shipping-options-menu');
            const chevron = document.getElementById('shipping-chevron');
            menu.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        }

        function selectShippingMethod(name, cost, subtitle) {
            selectedShippingName = name;
            selectedShippingCost = cost;
            document.getElementById('shipping-label-title').textContent = `Pengiriman ${name}`;
            document.getElementById('shipping-label-sub').textContent = subtitle;
            document.getElementById('shipping-label-cost').textContent = formatRpCompact(cost);
            toggleShippingOptions();
            renderOrdersPage();
        }

        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            const buttons = document.querySelectorAll('.payment-method-btn');
            buttons.forEach(btn => {
                const isSelected = btn.getAttribute('data-payment') === method;
                const radio = btn.querySelector('.payment-radio');
                const labelSpan = btn.querySelector('span');
                if (isSelected) {
                    btn.className = 'payment-method-btn border-[1.5px] border-[#1e4930] bg-[#f3f7f4] rounded-xl px-4 py-3.5 flex items-center justify-between gap-2 transition cursor-pointer';
                    if (labelSpan) labelSpan.className = 'flex items-center gap-2.5 font-bold text-[#143d23]';
                    if (radio) radio.className = 'payment-radio w-4 h-4 rounded-full border-[5px] border-[#1e4930] bg-white shrink-0';
                } else {
                    btn.className = 'payment-method-btn border border-[#e6e2d8] bg-white hover:border-[#2b6346]/60 rounded-xl px-4 py-3.5 flex items-center justify-between gap-2 transition cursor-pointer';
                    if (labelSpan) labelSpan.className = 'flex items-center gap-2.5 font-semibold text-[#3b3935]';
                    if (radio) radio.className = 'payment-radio w-4 h-4 rounded-full border-2 border-[#dedad0] flex items-center justify-center shrink-0';
                }
            });

            const hintEl = document.getElementById('payment-method-hint');
            if (method === 'QRIS / E-Wallet') {
                hintEl.textContent = 'Kode QR dan petunjuk pembayaran akan tersedia setelah pesanan dikonfirmasi.';
            } else if (method === 'Transfer Bank') {
                hintEl.textContent = 'Nomor Virtual Account dan instruksi transfer bank akan tersedia setelah pesanan dikonfirmasi.';
            } else {
                hintEl.textContent = 'Pembayaran tunai dilakukan langsung kepada kurir saat pesanan jamu diterima.';
            }
        }

        function submitOrderCheckout() {
            const cart = getCartItems();
            const errEl = document.getElementById('order-page-error');

            if (cart.length === 0) {
                errEl.textContent = 'Tambahkan minimal 1 produk jamu ke keranjang terlebih dahulu.';
                errEl.classList.remove('hidden');
                return;
            }

            const recipientName = document.getElementById('order-recipient-name').value.trim();
            const recipientPhone = document.getElementById('order-recipient-phone').value.trim();
            const recipientAddress = document.getElementById('order-recipient-address').value.trim();

            if (!recipientName || !recipientPhone || !recipientAddress) {
                errEl.textContent = 'Mohon lengkapi nama penerima, nomor telepon, dan alamat pengiriman.';
                errEl.classList.remove('hidden');
                return;
            }

            errEl.classList.add('hidden');

            const subtotal = cart.reduce((sum, item) => sum + (Number(item.qty) * Number(item.price_num)), 0);
            const grandTotal = subtotal + selectedShippingCost;
            const totalBottles = cart.reduce((sum, item) => sum + Number(item.qty), 0);
            const now = new Date();
            const MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const dd = String(now.getDate()).padStart(2, '0');
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const yy = String(now.getFullYear()).slice(-2);
            const hh = String(now.getHours()).padStart(2, '0');
            const mi = String(now.getMinutes()).padStart(2, '0');
            const seqNum = String(Math.floor(100 + Math.random() * 899));
            const orderCode = `TYP-${yy}${mm}${dd}-${seqNum}`;
            const resiCode = `TYP-MLG-${seqNum}`;
            const dateDisplay = `${dd} ${MONTHS_SHORT[now.getMonth()]} ${now.getFullYear()}`;
            const dateTimeDisplay = `${dateDisplay} · ${hh}.${mi}`;

            // Simpan pesanan terkonfirmasi ke localStorage agar sinkron ke Pesanan Saya & Admin Backoffice
            const pastOrders = JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
            pastOrders.unshift({
                code: orderCode,
                resi: resiCode,
                dateDisplay,
                dateTimeDisplay,
                customer: recipientName,
                phone: recipientPhone,
                address: recipientAddress,
                area: recipientAddress.split(',').slice(-2).join(',').trim() || 'Kota Malang',
                items: cart,
                bottles: totalBottles,
                subtotal,
                shippingName: selectedShippingName,
                shippingCost: selectedShippingCost,
                grandTotal,
                paymentStatus: 'Lunas',
                paymentMethod: selectedPaymentMethod,
                paymentNote: 'Payment gateway terverifikasi',
                step: 1,
                shippingStatus: 'Menunggu Konfirmasi',
                shippingNote: 'Alokasi batch FEFO tersedia'
            });
            localStorage.setItem('typ_herbal_orders', JSON.stringify(pastOrders));

            document.getElementById('checkout-done-details').innerHTML = `
                <div class="flex justify-between gap-4">
                    <span class="text-[#7c766d]">Kode Pesanan</span>
                    <span class="font-bold text-[#143d23]">${orderCode}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-[#7c766d]">Penerima</span>
                    <span class="font-bold text-[#18221b]">${recipientName} (${recipientPhone})</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-[#7c766d]">Pengiriman</span>
                    <span class="font-semibold text-[#18221b]">${selectedShippingName} (${formatRpCompact(selectedShippingCost)})</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-[#7c766d]">Metode Pembayaran</span>
                    <span class="font-bold text-[#1e4930]">${selectedPaymentMethod}</span>
                </div>
                <div class="flex justify-between gap-4 pt-2 border-t border-[#e1e7e2]">
                    <span class="font-bold text-[#18221b]">Total Bayar (${totalBottles} botol)</span>
                    <span class="font-bold text-sm text-[#143d23]">${formatRpCompact(grandTotal)}</span>
                </div>
            `;

            // Kosongkan keranjang setelah order dikonfirmasi
            saveCartItems([]);
            renderOrdersPage();

            const modal = document.getElementById('checkout-done-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCheckoutDoneModal() {
            const modal = document.getElementById('checkout-done-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderOrdersPage();
        });

        // Sinkron jika keranjang diubah dari modal navbar kanan atas
        window.addEventListener('typ-cart-updated', function () {
            renderOrdersPage();
        });
    </script>
</body>
</html>
