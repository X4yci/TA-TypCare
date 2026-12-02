<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pesanan Saya — TYP Herbal Drink</title>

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

            <!-- Page Header & Back Link -->
            <div class="mt-5 xl:mt-6 flex flex-col sm:flex-row sm:items-start justify-between gap-3 px-1">
                <div>
                    <h1 class="text-[28px] sm:text-[32px] font-bold text-[#143d23] tracking-tight leading-tight">
                        Pesanan saya
                    </h1>
                    <p class="text-xs sm:text-[13px] text-[#7c766d] mt-1">
                        Pantau perjalanan jamumu dan temukan kembali favoritmu.
                    </p>
                </div>

                <a
                    href="{{ route('products') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3b423c] hover:text-[#143d23] transition self-start sm:mt-2"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Lanjut belanja</span>
                </a>
            </div>

            <!-- Filter Pill Buttons -->
            <div class="mt-5 flex items-center gap-2 flex-wrap px-1">
                <button
                    type="button"
                    data-status="all"
                    onclick="filterMyOrders('all')"
                    class="my-order-filter-btn bg-[#1e4930] text-white font-semibold text-xs px-5 py-2.5 rounded-full transition cursor-pointer"
                >
                    Semua
                </button>
                <button
                    type="button"
                    data-status="Menunggu Konfirmasi"
                    onclick="filterMyOrders('Menunggu Konfirmasi')"
                    class="my-order-filter-btn bg-white border border-[#e5dfd3] text-[#4a4843] hover:border-[#2b6346] font-medium text-xs px-5 py-2.5 rounded-full transition cursor-pointer"
                >
                    Menunggu Konfirmasi
                </button>
                <button
                    type="button"
                    data-status="Diproses"
                    onclick="filterMyOrders('Diproses')"
                    class="my-order-filter-btn bg-white border border-[#e5dfd3] text-[#4a4843] hover:border-[#2b6346] font-medium text-xs px-5 py-2.5 rounded-full transition cursor-pointer"
                >
                    Diproses
                </button>
                <button
                    type="button"
                    data-status="Dikirim"
                    onclick="filterMyOrders('Dikirim')"
                    class="my-order-filter-btn bg-white border border-[#e5dfd3] text-[#4a4843] hover:border-[#2b6346] font-medium text-xs px-5 py-2.5 rounded-full transition cursor-pointer"
                >
                    Dikirim
                </button>
                <button
                    type="button"
                    data-status="Selesai"
                    onclick="filterMyOrders('Selesai')"
                    class="my-order-filter-btn bg-white border border-[#e5dfd3] text-[#4a4843] hover:border-[#2b6346] font-medium text-xs px-5 py-2.5 rounded-full transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>

            <!-- Orders List Container (Kosong jika belum ada konfirmasi pesanan/pembayaran) -->
            <div id="my-orders-list-container" class="mt-5 space-y-5">
                <!-- Populated dynamically from localStorage typ_herbal_orders -->
            </div>

            <!-- Bottom Help Notice -->
            <div class="mt-6 text-center">
                <p class="inline-flex items-center justify-center gap-2 text-xs text-[#7c766d]">
                    <svg class="w-3.5 h-3.5 text-[#3b423c] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Ada pertanyaan tentang pesananmu? Hubungi kami dengan menyertakan nomor pesanan.</span>
                </p>
            </div>
        </div>

        <!-- Bottom Footer -->
        <footer class="mt-7 xl:mt-9 pt-3.5 border-t border-[#e8e2d7] flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px]">
            <div class="text-[#8c867c]">&copy; 2026 TYP Herbal Drink</div>
            <div class="text-[#8c867c]">Segar tersimpan. Takaran tepat. Ritual siap dilanjutkan.</div>
            <div class="font-bold uppercase tracking-[0.05em] text-[#24583c]">BERAKAR DI INDONESIA</div>
        </footer>
    </div>

    <script>
        const ASSET_IMAGE_BASE = "{{ asset('image') }}/";
        let activeMyOrderFilter = 'all';

        function formatRpCompact(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        }

        function getConfirmedOrders() {
            try {
                return JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
            } catch (e) {
                return [];
            }
        }

        // Petakan tahapan admin (1..5) menjadi 4 tahapan pelanggan (Menunggu Konfirmasi, Diproses, Dikirim, Selesai)
        function mapOrderToCustomerStage(order) {
            if (order.shippingStatus === 'Dibatalkan') {
                return {
                    stageKey: 'Dibatalkan',
                    stageNum: 0,
                    badgeLabel: 'Dibatalkan',
                    badgeClass: 'bg-[#fdf0f0] text-[#b42323]',
                    bannerTitle: 'Pesanan dibatalkan',
                    bannerSub: 'Stok botol telah dikembalikan ke kode batch asal.'
                };
            }

            const step = Number(order.step || 1);
            if (step >= 5 || order.shippingStatus === 'Selesai') {
                return {
                    stageKey: 'Selesai',
                    stageNum: 4,
                    badgeLabel: 'Selesai',
                    badgeClass: 'bg-[#e6f4ea] text-[#143d23]',
                    bannerTitle: 'Pesanan telah tiba di tujuan',
                    bannerSub: 'Terima kasih telah menikmati racikan segar TYP Herbal Drink.'
                };
            }
            if (step === 4 || order.shippingStatus === 'Kurir menuju lokasi' || order.shippingStatus === 'Dikirim') {
                return {
                    stageKey: 'Dikirim',
                    stageNum: 3,
                    badgeLabel: 'Dikirim',
                    badgeClass: 'bg-[#fef3e0] text-[#c2610c]',
                    bannerTitle: 'Dalam perjalanan ke rumahmu',
                    bannerSub: 'Estimasi tiba hari ini, 14.00–17.00'
                };
            }
            if (step === 2 || step === 3 || order.shippingStatus === 'Sedang diracik' || order.shippingStatus === 'Dikemas ice pack 4°C' || order.shippingStatus === 'Diproses') {
                return {
                    stageKey: 'Diproses',
                    stageNum: 2,
                    badgeLabel: 'Diproses',
                    badgeClass: 'bg-[#e8f1eb] text-[#1e5631]',
                    bannerTitle: 'Racikan jamu sedang disiapkan',
                    bannerSub: 'Disiapkan segar dengan alokasi batch FEFO dan suhu sejuk 16°C.'
                };
            }
            return {
                stageKey: 'Menunggu Konfirmasi',
                stageNum: 1,
                badgeLabel: 'Menunggu Konfirmasi',
                badgeClass: 'bg-[#fef3c7] text-[#9a5018]',
                bannerTitle: 'Menunggu konfirmasi pesanan',
                bannerSub: 'Pesanan telah diterima dan sedang menunggu konfirmasi dari tim TYP Herbal Drink.'
            };
        }

        function filterMyOrders(status) {
            activeMyOrderFilter = status;
            const buttons = document.querySelectorAll('.my-order-filter-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-status') === status) {
                    btn.className = 'my-order-filter-btn bg-[#1e4930] text-white font-semibold text-xs px-5 py-2.5 rounded-full transition cursor-pointer';
                } else {
                    btn.className = 'my-order-filter-btn bg-white border border-[#e5dfd3] text-[#4a4843] hover:border-[#2b6346] font-medium text-xs px-5 py-2.5 rounded-full transition cursor-pointer';
                }
            });
            renderMyOrders();
        }

        function renderStepperHtml(stageNum) {
            const steps = [
                { num: 1, label: 'Menunggu Konfirmasi' },
                { num: 2, label: 'Diproses' },
                { num: 3, label: 'Dikirim' },
                { num: 4, label: 'Selesai' }
            ];

            return `
                <div class="mt-6 px-2 sm:px-6">
                    <div class="relative flex items-center justify-between">
                        ${steps.map((s, idx) => {
                            const isDone = stageNum > s.num || (stageNum === 4 && s.num === 4);
                            const isCurrent = stageNum === s.num && stageNum !== 4;
                            const lineActive = stageNum > s.num;

                            let circleHtml = '';
                            if (isDone) {
                                circleHtml = `
                                    <div class="w-7 h-7 rounded-full bg-[#1e4930] text-white flex items-center justify-center shrink-0 z-10">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                `;
                            } else if (isCurrent) {
                                circleHtml = `
                                    <div class="w-7 h-7 rounded-full bg-[#d97706] text-white flex items-center justify-center shrink-0 z-10 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-white"></span>
                                    </div>
                                `;
                            } else {
                                circleHtml = `
                                    <div class="w-7 h-7 rounded-full bg-[#f0ede6] text-[#9a948a] flex items-center justify-center shrink-0 z-10">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#9a948a]"></span>
                                    </div>
                                `;
                            }

                            const connectorHtml = idx < steps.length - 1
                                ? `<div class="h-[2px] flex-1 mx-2 ${lineActive ? 'bg-[#1e4930]' : 'bg-[#e8e3d9]'}"></div>`
                                : '';

                            return circleHtml + connectorHtml;
                        }).join('')}
                    </div>
                    <div class="grid grid-cols-4 mt-2.5 text-[11px] sm:text-xs">
                        ${steps.map((s, idx) => {
                            const isDone = stageNum > s.num || (stageNum === 4 && s.num === 4);
                            const isCurrent = stageNum === s.num && stageNum !== 4;
                            const alignClass = idx === 0 ? 'text-left' : (idx === 3 ? 'text-right' : 'text-center');
                            const colorClass = isCurrent
                                ? 'font-bold text-[#c2610c]'
                                : (isDone ? 'font-semibold text-[#18221b]' : 'font-medium text-[#8c867c]');
                            return `<div class="${alignClass} ${colorClass}">${s.label}</div>`;
                        }).join('')}
                    </div>
                </div>
            `;
        }

        function renderMyOrders() {
            const container = document.getElementById('my-orders-list-container');
            const allOrders = getConfirmedOrders();

            // Jika belum ada konfirmasi pembayaran / pemesanan -> tidak menampilkan kartu estimasi pesanan
            if (allOrders.length === 0) {
                container.innerHTML = `
                    <div class="bg-white rounded-2xl border border-[#ebe6dc] p-10 sm:p-12 text-center shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <div class="w-12 h-12 rounded-2xl bg-[#eef3ef] text-[#2b6346] flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        </div>
                        <h2 class="text-base font-bold text-[#18221b] mt-4">Belum ada pesanan yang dikonfirmasi</h2>
                        <p class="text-xs text-[#7c766d] mt-1.5 max-w-md mx-auto leading-relaxed">
                            Kamu belum memiliki transaksi atau konfirmasi pembayaran. Estimasi perjalanan pesanan akan tampil di sini setelah kamu mengonfirmasi pesanan.
                        </p>
                        <a
                            href="{{ route('products') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#1e4930] hover:bg-[#163824] text-white font-semibold text-xs px-6 py-3 transition"
                        >
                            <span>Mulai Belanja Jamu</span>
                        </a>
                    </div>
                `;
                return;
            }

            const filtered = allOrders.filter(order => {
                if (activeMyOrderFilter === 'all') return true;
                const stage = mapOrderToCustomerStage(order);
                return stage.stageKey === activeMyOrderFilter;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bg-white rounded-2xl border border-[#ebe6dc] p-8 text-center text-xs text-[#8c867c]">
                        Tidak ada pesanan dengan status "${activeMyOrderFilter}".
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(order => {
                const stage = mapOrderToCustomerStage(order);
                const items = Array.isArray(order.items) ? order.items : [];
                const totalBottles = Number(order.bottles || items.reduce((s, i) => s + Number(i.qty || 0), 0));
                const subtotal = Number(order.subtotal || items.reduce((s, i) => s + (Number(i.qty || 0) * Number(i.price_num || 0)), 0));
                const shippingCost = Number(order.shippingCost || 10000);
                const grandTotal = Number(order.grandTotal || (subtotal + shippingCost));
                const shippingName = order.shippingName || 'Reguler';

                return `
                    <article class="bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-7 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <!-- Top Row: Order Code & Status Pill -->
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <h2 class="text-[18px] sm:text-[20px] font-bold text-[#18221b] tracking-tight">${order.code}</h2>
                                <p class="text-[11.5px] text-[#8c867c] mt-0.5">
                                    Tanggal pesanan: ${order.dateTimeDisplay || order.dateDisplay || '-'}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 ${stage.badgeClass} font-bold text-xs px-3.5 py-1.5 rounded-xl self-start shrink-0">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                </svg>
                                <span>${stage.badgeLabel}</span>
                            </span>
                        </div>

                        <!-- 4-Step Progress Stepper -->
                        ${renderStepperHtml(stage.stageNum)}

                        <!-- Status Estimation Banner -->
                        <div class="mt-5 bg-[#eef3ef] rounded-2xl px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#1e4930] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                                <div>
                                    <p class="text-xs font-bold text-[#143d23]">${stage.bannerTitle}</p>
                                    <p class="text-[11px] text-[#5c6e63] mt-0.5">${stage.bannerSub}</p>
                                </div>
                            </div>
                            <span class="text-[11.5px] font-medium text-[#4a6453] shrink-0">Pengiriman ${shippingName}</span>
                        </div>

                        <!-- Bottom 2-Column Details: Detail produk & Alamat pengiriman -->
                        <div class="mt-5 pt-5 border-t border-[#efebe2] grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <!-- Left: Detail Produk -->
                            <div class="lg:col-span-7">
                                <div class="flex items-center justify-between mb-3.5">
                                    <h3 class="text-xs font-bold text-[#18221b]">Detail produk</h3>
                                    <span class="text-[11px] text-[#8c867c]">${totalBottles} botol</span>
                                </div>

                                <div class="divide-y divide-[#efebe2]">
                                    ${items.map(item => `
                                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-3.5 min-w-0">
                                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#f4efe6] border border-[#ebe6dc] shrink-0">
                                                    <img
                                                        src="${ASSET_IMAGE_BASE + (item.image || '2.jpeg')}"
                                                        alt="${item.name}"
                                                        class="w-full h-full object-cover ${item.position || 'object-center'}"
                                                    >
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[13px] font-bold text-[#18221b] truncate">${item.name} · ${item.volume || '250 ml'}</p>
                                                    <p class="text-[11px] text-[#8c867c] mt-0.5">${formatRpCompact(item.price_num)} / botol · ${item.qty} botol</p>
                                                    <span class="inline-block mt-1.5 bg-[#f2f1ed] text-[#6d685f] text-[10.5px] font-medium px-2.5 py-0.5 rounded-md">
                                                        Kode batch: ${(item.batch || 'KA-2811').replace(/^BATCH-/, '')}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="text-xs font-bold text-[#18221b] shrink-0">
                                                ${formatRpCompact(Number(item.qty) * Number(item.price_num))}
                                            </span>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>

                            <!-- Right: Alamat pengiriman & Ringkasan Harga -->
                            <div class="lg:col-span-5 lg:border-l lg:border-[#efebe2] lg:pl-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xs font-bold text-[#18221b]">Alamat pengiriman</h3>
                                    <p class="text-xs font-bold text-[#18221b] mt-2">${order.customer || '-'} · ${order.phone || '-'}</p>
                                    <p class="text-[11.5px] text-[#7c766d] mt-1 leading-relaxed">${order.address || '-'}</p>
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-[#efebe2] space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#7c766d]">Subtotal</span>
                                        <span class="font-bold text-[#18221b]">${formatRpCompact(subtotal)}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#7c766d]">Ongkir · ${shippingName}</span>
                                        <span class="font-bold text-[#18221b]">${formatRpCompact(shippingCost)}</span>
                                    </div>
                                    <div class="pt-2.5 mt-2 border-t border-[#efebe2] flex items-baseline justify-between">
                                        <span class="text-[13.5px] font-bold text-[#18221b]">Total bayar</span>
                                        <span class="text-[20px] font-bold text-[#143d23]">${formatRpCompact(grandTotal)}</span>
                                    </div>
                                    <p class="text-[11px] text-[#8c867c] pt-1">
                                        Metode pembayaran: ${order.paymentMethod || 'QRIS'}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderMyOrders();
        });
    </script>
</body>
</html>
