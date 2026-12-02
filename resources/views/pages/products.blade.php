<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Koleksi Produk TYP Herbal — TYP Herbal Drink</title>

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
        /* Custom horizontal scrollbar for product carousel */
        #products-grid::-webkit-scrollbar {
            height: 6px;
        }
        #products-grid::-webkit-scrollbar-track {
            background: #efeae0;
            border-radius: 9999px;
        }
        #products-grid::-webkit-scrollbar-thumb {
            background: #2b6346;
            border-radius: 9999px;
        }
        #products-grid::-webkit-scrollbar-thumb:hover {
            background: #1f4833;
        }
    </style>
</head>
<body class="min-h-dvh flex flex-col bg-[#faf8f4] text-[#1e1e1c] antialiased selection:bg-[#2b6346] selection:text-white">

    @php
        $currentUser = session('auth_user');
        $fullName = $currentUser['name'] ?? 'Rinaldi Mulya Putra';
        $shortName = explode(' ', trim($fullName))[0] ?: 'Rinaldi';
        $customerAddress = $currentUser['alamat'] ?? 'Jl. Soekarno Hatta No. 18, Kota Malang';

        $products = [
            [
                'slug' => 'kunyit-asam-royal',
                'name_line_1' => 'Kunyit Asam',
                'name_line_2' => 'Royal',
                'full_name' => 'Kunyit Asam Royal',
                'breadcrumb_name' => 'Kunyit Asam Royal',
                'benefit' => 'Daily Detox & Antioksidan',
                'category' => 'Daily Detox',
                'category_badge' => 'DAILY DETOX',
                'volume' => '250 ml',
                'process_label' => '250 ml · Racikan Segar Alami',
                'price' => 'Rp 15.000',
                'price_num' => 15000,
                'image' => '2.jpeg',
                'position' => 'object-[48%_45%]',
                'detail_position_1' => 'object-[48%_46%] scale-100',
                'detail_position_2' => 'object-[48%_52%] scale-[1.07]',
                'taste_note' => 'Segar, Asam Manis Alami & Harum Kunyit',
                'thumb_caption' => 'Kunyit segar, asam jawa, gula aren, dan kayu manis Nusantara.',
                'ritual_text' => 'Membantu menyegarkan tubuh, meredakan nyeri haid, melancarkan pencernaan, dan kaya antioksidan kurkumin alami.',
                'batch_prefix' => 'KA',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/2 botol',
                'energy_per_serving' => '45 kkal',
                'drink_time' => 'Pagi & sore',
                'recommendation' => 'Setelah makan',
                'ritual_short' => 'Nikmati pagi & sore setelah makan.',
                'ingredients' => [
                    ['name' => 'Rimpang Kunyit Segar', 'percent' => 55, 'color' => '#2b6346'],
                    ['name' => 'Asam Jawa Murni', 'percent' => 20, 'color' => '#dc7653'],
                    ['name' => 'Gula Aren / Gula Jawa', 'percent' => 18, 'color' => '#c59b38'],
                    ['name' => 'Kayu Manis & Sejumput Garam', 'percent' => 7, 'color' => '#e8e2d5'],
                ],
            ],
            [
                'slug' => 'beras-kencur',
                'name_line_1' => 'Beras Kencur',
                'name_line_2' => 'Creamy',
                'full_name' => 'Beras Kencur Creamy',
                'breadcrumb_name' => 'Beras Kencur',
                'benefit' => 'Stamina & Pegal Linu',
                'category' => 'Stamina',
                'category_badge' => 'STAMINA',
                'volume' => '250 ml',
                'process_label' => '250 ml · Racikan Segar Alami',
                'price' => 'Rp 16.000',
                'price_num' => 16000,
                'image' => '3.jpeg',
                'position' => 'object-[58%_78%]',
                'detail_position_1' => 'object-[58%_82%] scale-100',
                'detail_position_2' => 'object-[62%_76%] scale-[1.07]',
                'taste_note' => 'Lembut Creamy, Manis Legit & Hangat Kencur',
                'thumb_caption' => 'Beras putih sangrai, rimpang kencur, gula aren, dan secang.',
                'ritual_text' => 'Membantu memulihkan stamina, meredakan pegal linu setelah beraktivitas, serta menjaga nafsu makan secara alami.',
                'batch_prefix' => 'BK',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/2 botol',
                'energy_per_serving' => '75 kkal',
                'drink_time' => 'Pagi & setelah aktivitas',
                'recommendation' => 'Kocok dahulu, setelah makan',
                'ritual_short' => 'Kocok perlahan sebelum diminum untuk pemulihan tenaga.',
                'ingredients' => [
                    ['name' => 'Sari Beras Putih Sangrai', 'percent' => 40, 'color' => '#2b6346'],
                    ['name' => 'Rimpang Kencur Segar', 'percent' => 30, 'color' => '#dc7653'],
                    ['name' => 'Gula Aren & Jahe Segar', 'percent' => 20, 'color' => '#c59b38'],
                    ['name' => 'Asam Jawa & Kayu Secang', 'percent' => 10, 'color' => '#e8e2d5'],
                ],
            ],
            [
                'slug' => 'temulawak-honey',
                'name_line_1' => 'Temulawak',
                'name_line_2' => 'Honey',
                'full_name' => 'Temulawak Honey',
                'breadcrumb_name' => 'Temulawak',
                'benefit' => 'Imunitas & Pencernaan',
                'category' => 'Immunity Boots',
                'category_badge' => 'IMMUNITY BOOTS',
                'volume' => '500 ml',
                'process_label' => '500 ml · Racikan Segar Alami',
                'price' => 'Rp 25.000',
                'price_num' => 25000,
                'image' => '1.jpeg',
                'position' => 'object-[47%_75%]',
                'detail_position_1' => 'object-[48%_80%] scale-100',
                'detail_position_2' => 'object-[47%_72%] scale-[1.07]',
                'taste_note' => 'Hangat Rempah Temulawak, Manis Madu & Segar Serai',
                'thumb_caption' => 'Temulawak segar, gula aren, serai wangi, dan asam jawa pilihan.',
                'ritual_text' => 'Membantu memelihara fungsi hati (liver), menjaga daya tahan tubuh, menenangkan lambung, dan meningkatkan nafsu makan.',
                'batch_prefix' => 'TW',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/4 botol',
                'energy_per_serving' => '60 kkal',
                'drink_time' => 'Pagi & malam',
                'recommendation' => 'Setelah makan',
                'ritual_short' => 'Nikmati rutin pagi & malam untuk imunitas dan fungsi hati.',
                'ingredients' => [
                    ['name' => 'Rimpang Temulawak Segar', 'percent' => 50, 'color' => '#2b6346'],
                    ['name' => 'Madu Murni & Gula Aren', 'percent' => 25, 'color' => '#dc7653'],
                    ['name' => 'Asam Jawa & Serai Wangi', 'percent' => 15, 'color' => '#c59b38'],
                    ['name' => 'Jahe Emprit & Daun Pandan', 'percent' => 10, 'color' => '#e8e2d5'],
                ],
            ],
            [
                'slug' => 'kunyit-asam-sirih',
                'name_line_1' => 'Kunyit Asam',
                'name_line_2' => 'Sirih',
                'full_name' => 'Kunyit Asam Sirih',
                'breadcrumb_name' => 'Kunyit Asam Sirih',
                'benefit' => 'Hangat Tubuh & Metabolisme',
                'category' => 'Daily Detox',
                'category_badge' => 'DAILY DETOX',
                'volume' => '250 ml',
                'process_label' => '250 ml · Racikan Segar Alami',
                'price' => 'Rp 18.000',
                'price_num' => 18000,
                'image' => '6.jpeg',
                'position' => 'object-[42%_64%]',
                'detail_position_1' => 'object-[44%_68%] scale-100',
                'detail_position_2' => 'object-[40%_62%] scale-[1.07]',
                'taste_note' => 'Segar Aromatik Daun Sirih, Asam & Manis Aren',
                'thumb_caption' => 'Kunyit segar, daun sirih hijau, asam jawa, dan gula aren.',
                'ritual_text' => 'Membantu menjaga kesegaran dan kebersihan tubuh dari dalam, mengurangi bau badan, serta mendukung metabolisme harian.',
                'batch_prefix' => 'KS',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/2 botol',
                'energy_per_serving' => '40 kkal',
                'drink_time' => 'Pagi atau sore',
                'recommendation' => 'Setelah makan',
                'ritual_short' => 'Konsumsi 1–2 kali sehari setelah makan untuk kesegaran alami.',
                'ingredients' => [
                    ['name' => 'Rimpang Kunyit Segar', 'percent' => 45, 'color' => '#2b6346'],
                    ['name' => 'Daun Sirih Hijau Segar', 'percent' => 25, 'color' => '#dc7653'],
                    ['name' => 'Asam Jawa Murni', 'percent' => 15, 'color' => '#c59b38'],
                    ['name' => 'Gula Aren Organik', 'percent' => 15, 'color' => '#e8e2d5'],
                ],
            ],
            [
                'slug' => 'jeruk-nipis-gula-batu',
                'name_line_1' => 'Jeruk Nipis',
                'name_line_2' => 'Gula Batu',
                'full_name' => 'Jeruk Nipis Gula Batu',
                'breadcrumb_name' => 'Jeruk Nipis Gula Batu',
                'benefit' => 'Kesegaran Tenggorokan & Vitamin C',
                'category' => 'Immunity Boots',
                'category_badge' => 'IMMUNITY BOOTS',
                'volume' => '250 ml',
                'process_label' => '250 ml · Racikan Segar Alami',
                'price' => 'Rp 15.000',
                'price_num' => 15000,
                'image' => '4.jpeg',
                'position' => 'object-[48%_60%]',
                'detail_position_1' => 'object-[48%_64%] scale-100',
                'detail_position_2' => 'object-[48%_58%] scale-[1.07]',
                'taste_note' => 'Segar Sitrus Jeruk Nipis & Manis Ringan Gula Batu',
                'thumb_caption' => 'Perasan jeruk nipis lokal segar dan kristal gula batu murni.',
                'ritual_text' => 'Membantu melegakan tenggorokan, mencukupi asupan Vitamin C alami, dan menyegarkan tubuh seketika.',
                'batch_prefix' => 'JN',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/2 botol',
                'energy_per_serving' => '50 kkal',
                'drink_time' => 'Siang & sore',
                'recommendation' => 'Setelah makan',
                'ritual_short' => 'Sajikan sejuk untuk kesegaran tenggorokan & asupan Vitamin C.',
                'ingredients' => [
                    ['name' => 'Air Mineral Murni', 'percent' => 55, 'color' => '#2b6346'],
                    ['name' => 'Perasan Jeruk Nipis Segar', 'percent' => 25, 'color' => '#dc7653'],
                    ['name' => 'Gula Batu Kristal Alami', 'percent' => 18, 'color' => '#c59b38'],
                    ['name' => 'Sejumput Garam Mineral', 'percent' => 2, 'color' => '#e8e2d5'],
                ],
            ],
            [
                'slug' => 'kunyit-asam-sirih-pinang-manjakani',
                'name_line_1' => 'Kunyit Asam Sirih',
                'name_line_2' => 'Pinang Manjakani',
                'full_name' => 'Kunyit Asam Sirih Pinang Manjakani',
                'breadcrumb_name' => 'Pinang Manjakani',
                'benefit' => 'Perawatan Alami & Vitalitas',
                'category' => 'Stamina',
                'category_badge' => 'STAMINA & VITALITAS',
                'volume' => '250 ml',
                'process_label' => '250 ml · Racikan Segar Alami',
                'price' => 'Rp 20.000',
                'price_num' => 20000,
                'image' => '5.jpeg',
                'position' => 'object-[42%_62%]',
                'detail_position_1' => 'object-[44%_66%] scale-100',
                'detail_position_2' => 'object-[40%_60%] scale-[1.07]',
                'taste_note' => 'Khas Rempah Tradisional, Kesat Ringan & Segar Aren',
                'thumb_caption' => 'Kunyit, daun sirih hijau, pinang muda, manjakani, asam jawa, dan gula aren.',
                'ritual_text' => 'Racikan khusus perawatan kewanitaan dan vitalitas alami yang membantu menjaga kebugaran serta kenyamanan siklus bulanan.',
                'batch_prefix' => 'KP',
                'storage_temp' => '16°C',
                'serving_size' => '125 ml',
                'serving_desc' => 'per saji · 1/2 botol',
                'energy_per_serving' => '45 kkal',
                'drink_time' => 'Pagi atau sore (2–3x/minggu)',
                'recommendation' => 'Setelah makan (tidak untuk ibu hamil)',
                'ritual_short' => 'Konsumsi terukur setelah makan untuk perawatan alami.',
                'ingredients' => [
                    ['name' => 'Rimpang Kunyit & Asam Jawa', 'percent' => 40, 'color' => '#2b6346'],
                    ['name' => 'Daun Sirih Hijau Segar', 'percent' => 25, 'color' => '#dc7653'],
                    ['name' => 'Ekstrak Pinang Muda & Manjakani', 'percent' => 20, 'color' => '#c59b38'],
                    ['name' => 'Gula Aren Organik', 'percent' => 15, 'color' => '#e8e2d5'],
                ],
            ],
        ];
    @endphp

    <!-- Main Page Container (Fits all Windows & Mac desktop viewports cleanly) -->
    <div class="flex-1 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10 py-4 xl:py-5 flex flex-col justify-between">
        <div>
            <!-- Floating Pill Header Navbar (Hidden on Sub-Isi View to match clean 3-column layout) -->
            <header id="products-top-navbar" class="w-full bg-white rounded-full border border-[#ebe6dc] px-6 sm:px-8 py-2.5 xl:py-3 flex items-center justify-between shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
                <!-- Left: Logo from public/image/image.png -->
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
                        onclick="if(!document.getElementById('product-detail-view').classList.contains('hidden')){ event.preventDefault(); closeProductDetailView(); }"
                        class="bg-[#e3ece6] text-[#1f5135] font-bold px-5 py-2 rounded-full transition"
                    >
                        Products
                    </a>
                    <a
                        href="{{ route('orders') }}"
                        class="text-[#5c5953] hover:text-[#1e1e1c] font-medium px-4 py-2 rounded-full transition"
                    >
                        Orders
                    </a>
                </nav>

                <!-- Right: Interactive User Profile Dropdown & Bag Icon -->
                @include('partials.user-dropdown')
            </header>

            <!-- =============================================================== -->
            <!-- VIEW 1: KATALOG KOLEKSI PRODUK (DAFTAR PRODUK)                  -->
            <!-- =============================================================== -->
            <div id="product-catalog-view">
                <!-- Back Link -->
                <div class="mt-4 xl:mt-5 px-1">
                    <a
                        href="{{ route('beranda') }}"
                        class="inline-flex items-center gap-2 text-xs font-bold text-[#2b6346] hover:text-[#1e4631] transition"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Kembali ke Home</span>
                    </a>
                </div>

                <!-- Page Heading, Count & Horizontal Slide Controls -->
                <div class="mt-3.5 xl:mt-4 px-1">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#24583c]">
                        RIMPANG PILIHAN. RACIKAN JUJUR.
                    </p>
                    <h1 class="font-display text-3xl sm:text-[36px] xl:text-[40px] font-bold text-[#1e1e1c] tracking-tight leading-tight mt-1">
                        Koleksi Produk TYP Herbal
                    </h1>
                    <div class="mt-1.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <p class="text-xs sm:text-[13px] text-[#7c766d]">
                            Temukan kebaikan yang paling dekat dengan kebutuhan harianmu.
                        </p>
                        <div class="flex items-center gap-3">
                            <p class="text-xs text-[#8c867c]">
                                <span id="racikan-count" class="font-semibold text-[#5c5852]">{{ count($products) }} racikan</span> alami tersedia
                            </p>
                            <!-- Slide Left / Right Buttons -->
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    onclick="slideProducts(-1)"
                                    aria-label="Geser ke kanan"
                                    class="w-7 h-7 rounded-full bg-white border border-[#ded8cc] hover:border-[#2b6346] hover:bg-[#2b6346] hover:text-white text-[#3b3935] flex items-center justify-center transition cursor-pointer shadow-2xs"
                                >
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    onclick="slideProducts(1)"
                                    aria-label="Geser ke kiri"
                                    class="w-7 h-7 rounded-full bg-white border border-[#ded8cc] hover:border-[#2b6346] hover:bg-[#2b6346] hover:text-white text-[#3b3935] flex items-center justify-center transition cursor-pointer shadow-2xs"
                                >
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Area: Sidebar Filter + Horizontally Slidable Product Cards -->
                <div class="mt-5 flex flex-col lg:flex-row gap-5 xl:gap-6 items-start">
                    <!-- Left Filter & Info Sidebar -->
                    <aside class="w-full lg:w-[210px] shrink-0">
                        <!-- Filter Title -->
                        <div class="flex items-center gap-2 text-xs font-bold text-[#1e1e1c] mb-2.5 px-1">
                            <svg class="w-3.5 h-3.5 text-[#24583c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                <line x1="17" y1="16" x2="23" y2="16"></line>
                            </svg>
                            <span>Pilih manfaat</span>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="space-y-1">
                            <button
                                type="button"
                                data-filter="all"
                                onclick="filterProducts('all')"
                                class="benefit-filter-btn w-full bg-[#2b6346] text-white font-semibold text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer"
                            >
                                <span>Semua</span>
                                <svg class="filter-check w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>

                            <button
                                type="button"
                                data-filter="Daily Detox"
                                onclick="filterProducts('Daily Detox')"
                                class="benefit-filter-btn w-full text-left text-[#5c5852] hover:bg-[#efeae0] hover:text-[#1e1e1c] font-medium text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer"
                            >
                                <span>Daily Detox</span>
                                <svg class="filter-check w-3.5 h-3.5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>

                            <button
                                type="button"
                                data-filter="Immunity Boots"
                                onclick="filterProducts('Immunity Boots')"
                                class="benefit-filter-btn w-full text-left text-[#5c5852] hover:bg-[#efeae0] hover:text-[#1e1e1c] font-medium text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer"
                            >
                                <span>Immunity Boots</span>
                                <svg class="filter-check w-3.5 h-3.5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>

                            <button
                                type="button"
                                data-filter="Stamina"
                                onclick="filterProducts('Stamina')"
                                class="benefit-filter-btn w-full text-left text-[#5c5852] hover:bg-[#efeae0] hover:text-[#1e1e1c] font-medium text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer"
                            >
                                <span>Stamina</span>
                                <svg class="filter-check w-3.5 h-3.5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-[#e8e2d7] my-4"></div>

                        <!-- Cold Storage Info Box -->
                        <div class="bg-[#e7efe9] border border-[#dce6df] rounded-2xl p-4">
                            <div class="text-[#2b6346] mb-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="2" y1="12" x2="22" y2="12"></line>
                                    <line x1="12" y1="2" x2="12" y2="22"></line>
                                    <path d="m20 16-4-4 4-4"></path>
                                    <path d="m4 8 4 4-4 4"></path>
                                    <path d="m16 4-4 4-4-4"></path>
                                    <path d="m8 20 4-4 4 4"></path>
                                </svg>
                            </div>
                            <h3 class="font-display text-[16.5px] font-bold text-[#24583c] leading-snug">
                                Segar, bukan<br>serba instan.
                            </h3>
                            <p class="text-[11px] text-[#6d7c72] leading-relaxed mt-1.5">
                                Simpan sejuk pada 16&deg;C. Kenali kesegaran racikan lewat informasi batch TYP.
                            </p>
                        </div>
                    </aside>

                    <!-- Right Product Cards Horizontal Carousel (Slides smoothly with Mouse Scroll Wheel) -->
                    <div class="flex-1 min-w-0 w-full">
                        <div
                            id="products-grid"
                            class="flex gap-4 overflow-x-auto pb-3"
                        >
                            @foreach ($products as $index => $product)
                                <article
                                    data-category="{{ $product['category'] }}"
                                    class="product-card shrink-0 w-[235px] sm:w-[242px] lg:w-[calc((100%-3rem)/4)] lg:min-w-[228px] bg-white rounded-[20px] border border-[#ebe6dc] overflow-hidden flex flex-col justify-between shadow-[0_1px_4px_rgba(0,0,0,0.02)] hover:border-[#d5cfc2] transition"
                                >
                                    <!-- Top Media Slot with Product Image & Volume Badge -->
                                    <div
                                        onclick="openProductDetailView({{ $index }})"
                                        class="relative h-[235px] xl:h-[250px] w-full bg-[#f5f0e6] overflow-hidden cursor-pointer group"
                                    >
                                        <img
                                            src="{{ asset('image/' . $product['image']) }}"
                                            alt="{{ $product['name_line_1'] }} {{ $product['name_line_2'] }}"
                                            draggable="false"
                                            class="w-full h-full object-cover {{ $product['position'] }} group-hover:scale-[1.03] transition duration-500"
                                        >
                                        <span class="absolute top-3.5 right-3.5 z-10 bg-white text-[#2c2a27] text-[10.5px] font-bold px-3 py-1 rounded-full shadow-xs">
                                            {{ $product['volume'] }}
                                        </span>
                                    </div>

                                    <!-- Bottom Card Details -->
                                    <div class="p-4 xl:p-5 flex-1 flex flex-col justify-between">
                                        <div>
                                            <h2 class="font-display text-[18.5px] xl:text-[20px] font-bold text-[#1e1e1c] leading-[1.22] min-h-[48px]">
                                                {{ $product['name_line_1'] }}
                                                @if ($product['name_line_2'])
                                                    <br>{{ $product['name_line_2'] }}
                                                @endif
                                            </h2>
                                            <p class="text-[11.5px] text-[#8c867c] mt-1.5">
                                                {{ $product['benefit'] }}
                                            </p>
                                        </div>

                                        <div class="mt-4">
                                            <p class="text-[15px] font-bold text-[#24583c]">
                                                {{ $product['price'] }}
                                            </p>

                                            <button
                                                type="button"
                                                onclick="openProductDetailView({{ $index }})"
                                                class="mt-3 w-full rounded-full border border-[#3b694f] text-[#1e3a2a] hover:bg-[#2b6346] hover:text-white text-xs font-semibold py-2.5 px-4 inline-flex items-center justify-center gap-2 transition cursor-pointer"
                                            >
                                                <span>Lihat Isi Produk</span>
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="7" y1="17" x2="17" y2="7"></line>
                                                    <polyline points="7 7 17 7 17 17"></polyline>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- VIEW 2: HALAMAN DETAIL ISI PRODUK                               -->
            <!-- =============================================================== -->
            <div id="product-detail-view" class="hidden">
                <!-- Breadcrumb: ← Daftar Produk / <Nama Jamu> -->
                <div class="mt-4 xl:mt-5 px-1">
                    <button
                        type="button"
                        onclick="closeProductDetailView()"
                        class="inline-flex items-center gap-2 text-xs font-bold text-[#2b6346] hover:text-[#1e4631] transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Daftar Produk</span>
                        <span class="text-[#8c867c] font-normal mx-0.5">/</span>
                        <span id="detail-breadcrumb-name" class="text-[#2b6346]">Beras Kencur</span>
                    </button>
                </div>

                <!-- 2-Column Detail Layout -->
                <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-7 xl:gap-10 items-start">
                    <!-- Left Column: Main Product Photo + Thumbnails & Caption -->
                    <div class="lg:col-span-5 max-w-[440px] w-full mx-auto lg:mx-0">
                        <!-- Main Hero Image Container -->
                        <div class="relative aspect-[4/4.35] w-full rounded-[24px] bg-[#ebe2d3] overflow-hidden shadow-[0_2px_12px_rgba(0,0,0,0.04)]">
                            <img
                                id="detail-main-img"
                                src="{{ asset('image/2.jpeg') }}"
                                alt="Kunyit Asam Royal"
                                draggable="false"
                                class="w-full h-full object-cover object-[48%_46%] transition-all duration-500"
                            >
                            <!-- Top-left Category Badge -->
                            <span
                                id="detail-category-badge"
                                class="absolute top-4 left-4 z-10 bg-white text-[#2c2a27] text-[10px] font-bold uppercase tracking-[0.06em] px-3.5 py-1.5 rounded-full shadow-xs"
                            >
                                DAILY DETOX
                            </span>
                        </div>

                        <!-- Bottom Thumbnails & Tagline Row -->
                        <div class="mt-3.5 flex items-center gap-3">
                            <!-- Thumbnail 1 -->
                            <button
                                type="button"
                                id="detail-thumb-btn-1"
                                onclick="switchDetailThumbnail(1)"
                                class="w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-[#2b6346] p-[2px] bg-white shrink-0 transition cursor-pointer"
                            >
                                <img
                                    id="detail-thumb-img-1"
                                    src="{{ asset('image/2.jpeg') }}"
                                    alt="Thumbnail 1"
                                    class="w-full h-full object-cover object-[48%_46%] rounded-[9px]"
                                >
                            </button>

                            <!-- Thumbnail 2 -->
                            <button
                                type="button"
                                id="detail-thumb-btn-2"
                                onclick="switchDetailThumbnail(2)"
                                class="w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-transparent hover:border-[#2b6346]/50 p-[2px] bg-white shrink-0 transition cursor-pointer"
                            >
                                <img
                                    id="detail-thumb-img-2"
                                    src="{{ asset('image/2.jpeg') }}"
                                    alt="Thumbnail 2"
                                    class="w-full h-full object-cover object-[48%_52%] scale-[1.07] rounded-[9px]"
                                >
                            </button>

                            <!-- Caption Text -->
                            <div class="pl-1">
                                <p class="text-[11.5px] font-bold text-[#24583c] leading-snug">
                                    Dari rimpang ke kesehatanmu.
                                </p>
                                <p id="detail-thumb-caption" class="text-[11px] text-[#8c867c] mt-0.5 leading-snug">
                                    Kunyit segar, asam jawa, gula aren, dan kayu manis Nusantara.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Product Info, "Kebaikan di dalamnya" Composition Card, & CTA -->
                    <div class="lg:col-span-7 pt-1">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.07em] text-[#24583c]">
                            DETAIL PRODUK · RACIKAN NUSANTARA
                        </p>

                        <h2 id="detail-product-title" class="font-display text-3xl sm:text-[38px] xl:text-[42px] font-bold text-[#1e1e1c] tracking-tight leading-tight mt-1">
                            Kunyit Asam Royal
                        </h2>

                        <!-- Volume & Price Row -->
                        <div class="mt-2 flex items-baseline justify-between gap-4">
                            <p id="detail-process-label" class="text-[13.5px] text-[#7c766d]">
                                250 ml · Racikan Segar Alami
                            </p>
                            <p id="detail-price-label" class="text-[22px] sm:text-[26px] font-bold text-[#24583c] tracking-tight">
                                Rp 15.000
                            </p>
                        </div>

                        <!-- Taste Character Banner -->
                        <div class="mt-3.5 bg-[#e8efe9] rounded-xl px-4 py-3 flex items-center gap-2.5 text-xs font-semibold text-[#24583c]">
                            <svg class="w-4 h-4 text-[#2b6346] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3-1.9 5.8a2 2 0 0 1-1.287 1.288L3 12l5.8 1.9a2 2 0 0 1 1.288 1.287L12 21l1.9-5.8a2 2 0 0 1 1.287-1.288L21 12l-5.8-1.9a2 2 0 0 1-1.288-1.287Z"></path>
                                <path d="M5 3v4"></path>
                                <path d="M3 5h4"></path>
                            </svg>
                            <span id="detail-taste-note">Segar, Asam Manis Alami &amp; Harum Kunyit</span>
                        </div>

                        <!-- Card: Kebaikan di dalamnya -->
                        <div class="mt-4 bg-white rounded-2xl border border-[#ebe6dc] p-5 sm:p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-display text-[20px] sm:text-[22px] font-bold text-[#1e1e1c]">
                                    Kebaikan di dalamnya
                                </h3>
                                <!-- Sprout / Herbal Icon -->
                                <svg class="w-5 h-5 text-[#2b6346] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 20h10"></path>
                                    <path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
                                    <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"></path>
                                    <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"></path>
                                </svg>
                            </div>

                            <!-- Multi-color Composition Bar -->
                            <div id="detail-composition-bar" class="mt-3.5 h-2.5 w-full rounded-full overflow-hidden flex bg-[#efeae0]">
                                <!-- Populated dynamically by JS -->
                            </div>

                            <!-- Ingredient Breakdown List -->
                            <div id="detail-ingredients-list" class="mt-4 space-y-2.5 text-[13px]">
                                <!-- Populated dynamically by JS -->
                            </div>
                        </div>

                        <!-- UNTUK RITUAL BAIKMU -->
                        <div class="mt-5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.07em] text-[#24583c]">
                                UNTUK RITUAL BAIKMU
                            </p>
                            <p id="detail-ritual-text" class="text-[13.5px] text-[#6d685f] mt-1 leading-relaxed">
                                Membantu menyegarkan tubuh, meredakan nyeri haid, melancarkan pencernaan, dan kaya antioksidan kurkumin alami.
                            </p>
                        </div>

                        <!-- Primary Dark Green Pill CTA Button -> Directly opens View 3 (Sub-Isi Page) -->
                        <button
                            type="button"
                            onclick="openSubIsiPageView()"
                            class="mt-5 w-full bg-[#2b6346] hover:bg-[#214e36] text-white font-semibold text-[13.5px] py-3.5 px-6 rounded-full inline-flex items-center justify-center gap-2.5 shadow-xs transition cursor-pointer"
                        >
                            <span>Lihat Sub-Isi (Batch, Takaran &amp; Order)</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- VIEW 3: HALAMAN SUB-ISI (BATCH, TAKARAN & ORDER)                -->
            <!-- Sesuai desain media_1795857443030_1b271574.png                  -->
            <!-- Tanpa bagian catatan & tanpa WA; Suhu Simpan 16°C; Mulai 0      -->
            <!-- =============================================================== -->
            <div id="product-sub-isi-view" class="hidden pt-1">
                <!-- Top Breadcrumb: ← Kembali ke Isi / <Nama Jamu> -->
                <div class="px-1">
                    <button
                        type="button"
                        onclick="backToDetailFromSubIsi()"
                        class="inline-flex items-center gap-2 text-xs font-bold text-[#2b6346] hover:text-[#1e4631] transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Kembali ke Isi</span>
                        <span class="text-[#8c867c] font-normal mx-0.5">/</span>
                        <span id="sub-breadcrumb-name" class="text-[#2b6346]">Kunyit Asam Royal</span>
                    </button>
                </div>

                <!-- Page Heading -->
                <div class="mt-4 px-1">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.07em] text-[#24583c]">
                        SUB ISI · TRANSPARAN DARI AWAL
                    </p>
                    <h1 class="font-display text-3xl sm:text-[38px] xl:text-[42px] font-bold text-[#1e1e1c] tracking-tight leading-tight mt-1">
                        Kenali setiap teguk.
                    </h1>
                    <p id="sub-subtitle-line" class="text-xs sm:text-[13.5px] text-[#7c766d] mt-1.5">
                        Kunyit Asam Royal · 250 ml — dari kesegaran produksi hingga kebutuhan harianmu.
                    </p>
                </div>

                <!-- 3-Column Equal Height Cards Grid -->
                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">
                    <!-- COLUMN 1: SMART BATCH — Informasi Batch Produksi -->
                    <div class="bg-white rounded-[22px] border border-[#ebe6dc] p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)] flex flex-col justify-between">
                        <div>
                            <!-- Eyebrow & Scan Icon -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-[0.07em] text-[#24583c]">SMART BATCH</span>
                                <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
                                    <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
                                    <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
                                    <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
                                    <line x1="7" y1="12" x2="17" y2="12"></line>
                                </svg>
                            </div>

                            <h2 class="font-display text-[22px] font-bold text-[#1e1e1c] mt-2 leading-snug">
                                Informasi Batch Produksi
                            </h2>

                            <!-- Kode Batch Box -->
                            <div class="mt-4 bg-[#e9f0eb] rounded-2xl px-4 py-4">
                                <p class="text-[9.5px] font-bold uppercase tracking-[0.07em] text-[#4c6b58]">KODE BATCH</p>
                                <p id="sub-batch-code" class="text-[20px] font-bold text-[#1f5135] tracking-tight mt-0.5">
                                    BATCH-KA-2811
                                </p>
                            </div>

                            <!-- 3 Info Rows: Tanggal Peras, Exp, Suhu Simpan (16°C) -->
                            <div class="mt-5 divide-y divide-[#efebe2] text-xs">
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#7c766d]">Tanggal Peras</span>
                                    <span id="sub-press-date" class="font-bold text-[#1e1e1c]">28 Nov 2026</span>
                                </div>
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#7c766d]">Exp</span>
                                    <span id="sub-exp-date" class="font-bold text-[#1e1e1c]">05 Des 2026</span>
                                </div>
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#7c766d]">Suhu Simpan</span>
                                    <span id="sub-storage-temp" class="font-bold text-[#1e1e1c]">16&deg;C</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Snowflake Storage Highlight (Suhu 16°C, tanpa bagian catatan) -->
                        <div class="mt-5 pt-4 border-t border-[#efebe2] flex items-center gap-2.5 text-[11.5px] font-semibold text-[#24583c]">
                            <svg class="w-4 h-4 text-[#2b6346] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <line x1="12" y1="2" x2="12" y2="22"></line>
                                <path d="m20 16-4-4 4-4"></path>
                                <path d="m4 8 4 4-4 4"></path>
                                <path d="m16 4-4 4-4-4"></path>
                                <path d="m8 20 4-4 4 4"></path>
                            </svg>
                            <span>Jaga tetap sejuk pada 16&deg;C untuk menjaga kesegaran racikan.</span>
                        </div>
                    </div>

                    <!-- COLUMN 2: PANDUAN KONSUMSI HARIAN — Takaran & Nilai Gizi -->
                    <div class="bg-[#e6efe9] rounded-[22px] border border-[#dce6df] p-6 flex flex-col justify-between">
                        <div>
                            <!-- Eyebrow & Cup Icon -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-[0.07em] text-[#24583c]">PANDUAN KONSUMSI HARIAN</span>
                                <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 3h14l-1.5 16a2 2 0 0 1-2 1.8H8.5a2 2 0 0 1-2-1.8L5 3z"></path>
                                    <line x1="6" y1="9" x2="18" y2="9"></line>
                                </svg>
                            </div>

                            <h2 class="font-display text-[22px] font-bold text-[#24583c] mt-2 leading-snug">
                                Takaran &amp; Nilai Gizi
                            </h2>

                            <!-- Big Serving Size -->
                            <div class="mt-4">
                                <p id="sub-serving-size" class="font-display text-[44px] sm:text-[48px] font-bold text-[#24583c] leading-none">
                                    125 ml
                                </p>
                                <p id="sub-serving-desc" class="text-xs text-[#546d5d] mt-1.5">
                                    per saji · 1/2 botol
                                </p>
                            </div>

                            <!-- 3 Nutrition Rows -->
                            <div class="mt-5 divide-y divide-[#d4e2d8] text-xs">
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#546d5d]">Energi per saji</span>
                                    <span id="sub-energy" class="font-bold text-[#1e1e1c]">45 kkal</span>
                                </div>
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#546d5d]">Waktu minum</span>
                                    <span id="sub-drink-time" class="font-bold text-[#1e1e1c] text-right">Pagi &amp; sore</span>
                                </div>
                                <div class="py-3.5 flex items-center justify-between gap-4">
                                    <span class="text-[#546d5d]">Anjuran</span>
                                    <span id="sub-recommendation" class="font-bold text-[#1e1e1c] text-right">Setelah makan</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom White Callout Card -->
                        <div class="mt-5 bg-white rounded-2xl p-4 flex items-center gap-3.5 shadow-[0_1px_3px_rgba(0,0,0,0.02)]">
                            <svg class="w-5 h-5 text-[#2b6346] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M12 2v2"></path>
                                <path d="M12 20v2"></path>
                                <path d="m4.93 4.93 1.41 1.41"></path>
                                <path d="m17.66 17.66 1.41 1.41"></path>
                                <path d="M2 12h2"></path>
                                <path d="M20 12h2"></path>
                                <path d="m6.34 17.66-1.41 1.41"></path>
                                <path d="m19.07 4.93-1.41 1.41"></path>
                            </svg>
                            <div>
                                <p class="text-xs font-bold text-[#1e1e1c]">Ritual kecil, setiap hari.</p>
                                <p id="sub-ritual-short" class="text-[11px] text-[#7c766d] mt-0.5 leading-snug">
                                    Nikmati pagi &amp; sore setelah makan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- COLUMN 3: PESAN LANGSUNG — Pesan atau masuk Keranjang (Mulai dari 0) -->
                    <div class="bg-white rounded-[22px] border border-[#ebe6dc] p-6 shadow-[0_1px_4px_rgba(0,0,0,0.02)] flex flex-col justify-between">
                        <div>
                            <!-- Eyebrow & Bag Icon -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-[0.07em] text-[#24583c]">PESAN LANGSUNG</span>
                                <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                            </div>

                            <h2 class="font-display text-[22px] font-bold text-[#1e1e1c] mt-2 leading-snug">
                                Pesan atau masuk Keranjang
                            </h2>

                            <!-- Customer Info -->
                            <div class="mt-3.5">
                                <p class="text-[11px] text-[#8c867c]">Memesan sebagai:</p>
                                <p class="text-xs font-bold text-[#1e1e1c] mt-0.5">{{ $fullName }}</p>

                                <div class="mt-2.5 bg-[#f5f3ee] rounded-xl px-3.5 py-2.5 flex items-center gap-2 text-[11.5px] text-[#5c5852]">
                                    <svg class="w-3.5 h-3.5 text-[#2b6346] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    <span id="sub-customer-address">{{ $customerAddress }}</span>
                                </div>
                            </div>

                            <!-- Product Mini Preview Row -->
                            <div class="mt-4 flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#f4efe6] shrink-0 border border-[#ebe6dc]">
                                    <img
                                        id="sub-order-thumb"
                                        src="{{ asset('image/2.jpeg') }}"
                                        alt="Kunyit Asam Royal"
                                        class="w-full h-full object-cover object-[48%_45%]"
                                    >
                                </div>
                                <div>
                                    <p id="sub-order-product-name" class="text-xs font-bold text-[#1e1e1c]">Kunyit Asam Royal</p>
                                    <p id="sub-order-product-meta" class="text-[11px] text-[#8c867c] mt-0.5">250 ml · Rp 15.000 per botol</p>
                                </div>
                            </div>

                            <!-- Quantity Stepper (Dimulai dari 0) & Total Price -->
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <div class="inline-flex items-center bg-[#f5f3ee] border border-[#e6e2d8] rounded-xl px-2 py-1.5 gap-3">
                                    <button
                                        type="button"
                                        onclick="changeSubOrderQty(-1)"
                                        aria-label="Kurangi jumlah"
                                        class="w-6 h-6 rounded-lg hover:bg-white text-[#4a4f47] hover:text-[#1e1e1c] font-bold flex items-center justify-center transition cursor-pointer"
                                    >
                                        &minus;
                                    </button>
                                    <span id="sub-order-qty-label" class="text-xs font-bold text-[#1e1e1c] min-w-[56px] text-center select-none">
                                        0 Botol
                                    </span>
                                    <button
                                        type="button"
                                        onclick="changeSubOrderQty(1)"
                                        aria-label="Tambah jumlah"
                                        class="w-6 h-6 rounded-lg hover:bg-white text-[#4a4f47] hover:text-[#1e1e1c] font-bold flex items-center justify-center transition cursor-pointer"
                                    >
                                        +
                                    </button>
                                </div>

                                <div class="text-right">
                                    <p class="text-[10.5px] text-[#8c867c]">Total</p>
                                    <p id="sub-order-total-price" class="text-[21px] sm:text-[23px] font-bold text-[#24583c] leading-tight">
                                        Rp 0
                                    </p>
                                </div>
                            </div>

                            <!-- Inline Validation / Status Feedback -->
                            <p id="sub-order-feedback" class="hidden mt-3 text-[11.5px] font-medium"></p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 space-y-2.5">
                            <button
                                type="button"
                                onclick="handleConfirmBuyNow()"
                                class="w-full rounded-full border border-[#2b6346] text-[#1f5135] hover:bg-[#e8efe9] font-semibold text-xs py-3 px-5 transition cursor-pointer"
                            >
                                Konfirmasi &amp; Beli Sekarang
                            </button>

                            <button
                                type="button"
                                onclick="handleViewCartFromSubIsi()"
                                class="w-full rounded-full bg-[#2b6346] hover:bg-[#214e36] text-white font-semibold text-xs py-3 px-5 transition cursor-pointer"
                            >
                                Lihat Keranjang <span id="sub-cart-count-badge" class="hidden ml-1"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <footer class="mt-6 xl:mt-8 pt-3.5 border-t border-[#e8e2d7] flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px]">
            <div class="text-[#8c867c]">&copy; 2026 TYP Herbal Drink</div>
            <div id="footer-center-tagline" class="text-[#8c867c]">Setiap racikan memiliki komposisi dan karakter tersendiri.</div>
            <div class="font-bold uppercase tracking-[0.05em] text-[#24583c]">BERAKAR DI INDONESIA</div>
        </footer>
    </div>

    <script>
        const JAMU_PRODUCTS = @json($products);
        const ASSET_IMAGE_BASE = "{{ asset('image') }}/";
        const ORDERS_PAGE_URL = "{{ route('orders') }}";
        const MONTHS_SHORT_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        let activeProductIndex = 0;
        let subOrderQty = 0;

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function addDays(base, days) {
            const d = new Date(base.getFullYear(), base.getMonth(), base.getDate());
            d.setDate(d.getDate() + days);
            return d;
        }

        function formatDateShortId(d) {
            return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_SHORT_ID[d.getMonth()]} ${d.getFullYear()}`;
        }

        function buildDynamicBatchCode(prefix) {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            return `BATCH-${prefix}-${dd}${mm}`;
        }

        function readShoppingCart() {
            try {
                return JSON.parse(localStorage.getItem('typ_herbal_cart') || '[]');
            } catch (e) {
                return [];
            }
        }

        function saveCartState(cartArr) {
            localStorage.setItem('typ_herbal_cart', JSON.stringify(cartArr));
            updateCartBadgeDisplay();
            if (typeof refreshNavbarCartUI === 'function') {
                refreshNavbarCartUI();
            }
        }

        function updateCartBadgeDisplay() {
            const cart = readShoppingCart();
            const totalItems = cart.reduce((acc, item) => acc + Number(item.qty || 0), 0);
            const badge = document.getElementById('sub-cart-count-badge');
            if (badge) {
                if (totalItems > 0) {
                    badge.textContent = `(${totalItems})`;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
        }

        // =====================================================================
        // VIEW 2: DETAIL ISI PRODUK
        // =====================================================================
        function openProductDetailView(index, updateHistory = true) {
            const product = JAMU_PRODUCTS[index];
            if (!product) return;
            activeProductIndex = index;

            document.getElementById('detail-breadcrumb-name').textContent = product.breadcrumb_name || product.full_name;
            document.getElementById('detail-product-title').textContent = product.full_name;
            document.getElementById('detail-category-badge').textContent = product.category_badge;
            document.getElementById('detail-process-label').textContent = product.process_label;
            document.getElementById('detail-price-label').textContent = product.price;
            document.getElementById('detail-taste-note').textContent = product.taste_note;
            document.getElementById('detail-thumb-caption').textContent = product.thumb_caption;
            document.getElementById('detail-ritual-text').textContent = product.ritual_text;

            const imgUrl = ASSET_IMAGE_BASE + product.image;
            const mainImg = document.getElementById('detail-main-img');
            mainImg.src = imgUrl;
            mainImg.alt = product.full_name;
            mainImg.className = `w-full h-full object-cover ${product.detail_position_1} transition-all duration-500`;

            const thumb1 = document.getElementById('detail-thumb-img-1');
            const thumb2 = document.getElementById('detail-thumb-img-2');
            thumb1.src = imgUrl;
            thumb1.className = `w-full h-full object-cover ${product.detail_position_1} rounded-[9px]`;
            thumb2.src = imgUrl;
            thumb2.className = `w-full h-full object-cover ${product.detail_position_2} rounded-[9px]`;
            switchDetailThumbnail(1);

            document.getElementById('detail-composition-bar').innerHTML = product.ingredients.map(ing => `
                <div style="width: ${ing.percent}%; background-color: ${ing.color};" class="h-full transition-all duration-500"></div>
            `).join('');

            document.getElementById('detail-ingredients-list').innerHTML = product.ingredients.map(ing => `
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-[3px] shrink-0" style="background-color: ${ing.color};"></span>
                        <span class="text-[#3b3935] font-medium">${ing.name}</span>
                    </div>
                    <span class="font-bold text-[#24583c]">${ing.percent}%</span>
                </div>
            `).join('');

            // Show navbar + Detail view, hide Catalog & Sub-Isi views
            document.getElementById('products-top-navbar').classList.remove('hidden');
            document.getElementById('product-catalog-view').classList.add('hidden');
            document.getElementById('product-sub-isi-view').classList.add('hidden');
            document.getElementById('product-detail-view').classList.remove('hidden');
            document.getElementById('footer-center-tagline').textContent = 'Kebaikan rimpang. Ritual yang berkelanjutan.';

            window.scrollTo({ top: 0, behavior: 'smooth' });

            if (updateHistory && window.history && window.history.pushState) {
                const url = new URL(window.location.href);
                url.searchParams.set('item', product.slug);
                url.searchParams.delete('view');
                window.history.pushState({ item: product.slug }, '', url.toString());
            }
        }

        function closeProductDetailView(updateHistory = true) {
            document.getElementById('products-top-navbar').classList.remove('hidden');
            document.getElementById('product-detail-view').classList.add('hidden');
            document.getElementById('product-sub-isi-view').classList.add('hidden');
            document.getElementById('product-catalog-view').classList.remove('hidden');
            document.getElementById('footer-center-tagline').textContent = 'Setiap racikan memiliki komposisi dan karakter tersendiri.';

            if (updateHistory && window.history && window.history.pushState) {
                const url = new URL(window.location.href);
                url.searchParams.delete('item');
                url.searchParams.delete('view');
                window.history.pushState({}, '', url.toString());
            }
        }

        function switchDetailThumbnail(thumbNumber) {
            const product = JAMU_PRODUCTS[activeProductIndex];
            if (!product) return;

            const mainImg = document.getElementById('detail-main-img');
            const btn1 = document.getElementById('detail-thumb-btn-1');
            const btn2 = document.getElementById('detail-thumb-btn-2');

            if (thumbNumber === 2) {
                mainImg.className = `w-full h-full object-cover ${product.detail_position_2} transition-all duration-500`;
                btn2.className = 'w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-[#2b6346] p-[2px] bg-white shrink-0 transition cursor-pointer';
                btn1.className = 'w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-transparent hover:border-[#2b6346]/50 p-[2px] bg-white shrink-0 transition cursor-pointer';
            } else {
                mainImg.className = `w-full h-full object-cover ${product.detail_position_1} transition-all duration-500`;
                btn1.className = 'w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-[#2b6346] p-[2px] bg-white shrink-0 transition cursor-pointer';
                btn2.className = 'w-[82px] sm:w-[88px] h-[62px] rounded-xl overflow-hidden border-2 border-transparent hover:border-[#2b6346]/50 p-[2px] bg-white shrink-0 transition cursor-pointer';
            }
        }

        // =====================================================================
        // VIEW 3: HALAMAN SUB-ISI (BATCH, TAKARAN & ORDER — MULAI DARI 0)
        // =====================================================================
        function openSubIsiPageView(updateHistory = true) {
            const product = JAMU_PRODUCTS[activeProductIndex];
            if (!product) return;

            // Reset qty to 0 every time entering Sub-Isi view
            subOrderQty = 0;

            const today = new Date();
            const expDate = addDays(today, 7);

            // Header & Breadcrumb
            document.getElementById('sub-breadcrumb-name').textContent = product.full_name;
            document.getElementById('sub-subtitle-line').textContent =
                `${product.full_name} · ${product.volume} — dari kesegaran produksi hingga kebutuhan harianmu.`;

            // Card 1: Informasi Batch Produksi (Suhu 16°C, tanpa bagian catatan)
            document.getElementById('sub-batch-code').textContent = buildDynamicBatchCode(product.batch_prefix);
            document.getElementById('sub-press-date').textContent = formatDateShortId(today);
            document.getElementById('sub-exp-date').textContent = formatDateShortId(expDate);
            document.getElementById('sub-storage-temp').textContent = product.storage_temp || '16°C';

            // Card 2: Takaran & Nilai Gizi (Sumber terpercaya)
            document.getElementById('sub-serving-size').textContent = product.serving_size;
            document.getElementById('sub-serving-desc').textContent = product.serving_desc;
            document.getElementById('sub-energy').textContent = product.energy_per_serving;
            document.getElementById('sub-drink-time').textContent = product.drink_time;
            document.getElementById('sub-recommendation').textContent = product.recommendation;
            document.getElementById('sub-ritual-short').textContent = product.ritual_short;

            // Card 3: Pesan atau masuk Keranjang (Dimulai dari 0)
            const orderThumb = document.getElementById('sub-order-thumb');
            orderThumb.src = ASSET_IMAGE_BASE + product.image;
            orderThumb.alt = product.full_name;
            orderThumb.className = `w-full h-full object-cover ${product.position}`;

            document.getElementById('sub-order-product-name').textContent = product.full_name;
            document.getElementById('sub-order-product-meta').textContent = `${product.volume} · ${product.price} per botol`;

            updateSubOrderQtyDisplay();
            hideSubOrderFeedback();
            updateCartBadgeDisplay();

            // Switch to Sub-Isi View (hide pill navbar to match reference layout)
            document.getElementById('products-top-navbar').classList.add('hidden');
            document.getElementById('product-catalog-view').classList.add('hidden');
            document.getElementById('product-detail-view').classList.add('hidden');
            document.getElementById('product-sub-isi-view').classList.remove('hidden');
            document.getElementById('footer-center-tagline').textContent = 'Segar tersimpan. Takaran tepat. Ritual siap dilanjutkan.';

            window.scrollTo({ top: 0, behavior: 'smooth' });

            if (updateHistory && window.history && window.history.pushState) {
                const url = new URL(window.location.href);
                url.searchParams.set('item', product.slug);
                url.searchParams.set('view', 'sub');
                window.history.pushState({ item: product.slug, view: 'sub' }, '', url.toString());
            }
        }

        function backToDetailFromSubIsi() {
            openProductDetailView(activeProductIndex, true);
        }

        function changeSubOrderQty(delta) {
            subOrderQty = Math.max(0, subOrderQty + delta);
            updateSubOrderQtyDisplay();
            if (subOrderQty > 0) {
                hideSubOrderFeedback();
            }
        }

        function updateSubOrderQtyDisplay() {
            const product = JAMU_PRODUCTS[activeProductIndex];
            const unitPrice = product ? Number(product.price_num) : 0;
            const total = subOrderQty * unitPrice;

            document.getElementById('sub-order-qty-label').textContent = `${subOrderQty} Botol`;
            document.getElementById('sub-order-total-price').textContent = formatRupiah(total);
        }

        function showSubOrderFeedback(message, isError = false) {
            const el = document.getElementById('sub-order-feedback');
            el.textContent = message;
            el.className = isError
                ? 'mt-3 text-[11.5px] font-semibold text-[#b42323]'
                : 'mt-3 text-[11.5px] font-semibold text-[#1f5135]';
            el.classList.remove('hidden');
        }

        function hideSubOrderFeedback() {
            const el = document.getElementById('sub-order-feedback');
            el.classList.add('hidden');
        }

        function addActiveProductToCart() {
            const product = JAMU_PRODUCTS[activeProductIndex];
            if (!product || subOrderQty <= 0) return false;

            const cart = readShoppingCart();
            const existing = cart.find(item => item.slug === product.slug);
            if (existing) {
                existing.qty = Number(existing.qty) + subOrderQty;
            } else {
                cart.push({
                    slug: product.slug,
                    name: product.full_name,
                    volume: product.volume,
                    price_num: product.price_num,
                    image: product.image,
                    position: product.position,
                    batch: buildDynamicBatchCode(product.batch_prefix),
                    qty: subOrderQty
                });
            }

            saveCartState(cart);
            return true;
        }

        function handleConfirmBuyNow() {
            const product = JAMU_PRODUCTS[activeProductIndex];
            if (!product) return;

            if (subOrderQty <= 0) {
                showSubOrderFeedback('Silakan tambahkan minimal 1 botol terlebih dahulu.', true);
                return;
            }

            addActiveProductToCart();
            window.location.href = ORDERS_PAGE_URL;
        }

        function handleViewCartFromSubIsi() {
            if (subOrderQty > 0) {
                addActiveProductToCart();
                subOrderQty = 0;
                updateSubOrderQtyDisplay();
                showSubOrderFeedback('Berhasil ditambahkan ke keranjang.', false);
            }
            if (typeof openUserModal === 'function') {
                openUserModal('cart');
            } else {
                window.location.href = ORDERS_PAGE_URL;
            }
        }

        window.addEventListener('typ-cart-updated', function () {
            updateCartBadgeDisplay();
        });

        // =====================================================================
        // CATALOG CAROUSEL & FILTERING
        // =====================================================================
        function slideProducts(direction) {
            const slider = document.getElementById('products-grid');
            if (!slider) return;
            const firstCard = slider.querySelector('.product-card:not(.hidden)');
            const scrollAmount = firstCard ? (firstCard.offsetWidth + 16) : 260;
            slider.scrollBy({
                left: direction * scrollAmount,
                behavior: 'smooth'
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateCartBadgeDisplay();

            const slider = document.getElementById('products-grid');
            if (slider) {
                slider.addEventListener('wheel', function (e) {
                    if (slider.scrollWidth <= slider.clientWidth) return;

                    const delta = Math.abs(e.deltaY) >= Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
                    if (delta === 0) return;

                    e.preventDefault();
                    slider.scrollBy({
                        left: delta * 1.6,
                        behavior: 'smooth'
                    });
                }, { passive: false });
            }

            const params = new URLSearchParams(window.location.search);
            const itemSlug = params.get('item');
            const viewMode = params.get('view');
            if (itemSlug) {
                const foundIdx = JAMU_PRODUCTS.findIndex(p => p.slug === itemSlug);
                if (foundIdx !== -1) {
                    openProductDetailView(foundIdx, false);
                    if (viewMode === 'sub') {
                        openSubIsiPageView(false);
                    }
                }
            }

            window.addEventListener('popstate', function () {
                const currentParams = new URLSearchParams(window.location.search);
                const slug = currentParams.get('item');
                const mode = currentParams.get('view');
                if (slug) {
                    const idx = JAMU_PRODUCTS.findIndex(p => p.slug === slug);
                    if (idx !== -1) {
                        openProductDetailView(idx, false);
                        if (mode === 'sub') {
                            openSubIsiPageView(false);
                        }
                        return;
                    }
                }
                closeProductDetailView(false);
            });
        });

        function filterProducts(category) {
            const buttons = document.querySelectorAll('.benefit-filter-btn');
            const cards = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            buttons.forEach(btn => {
                const isMatch = btn.getAttribute('data-filter') === category;
                const checkIcon = btn.querySelector('.filter-check');

                if (isMatch) {
                    btn.className = 'benefit-filter-btn w-full bg-[#2b6346] text-white font-semibold text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer';
                    if (checkIcon) checkIcon.classList.remove('hidden');
                } else {
                    btn.className = 'benefit-filter-btn w-full text-left text-[#5c5852] hover:bg-[#efeae0] hover:text-[#1e1e1c] font-medium text-xs px-4 py-2.5 rounded-xl flex items-center justify-between transition cursor-pointer';
                    if (checkIcon) checkIcon.classList.add('hidden');
                }
            });

            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (category === 'all' || cardCat === category) {
                    card.classList.remove('hidden');
                    card.classList.add('flex');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('flex');
                }
            });

            const slider = document.getElementById('products-grid');
            if (slider) {
                slider.scrollTo({ left: 0, behavior: 'smooth' });
            }

            const countEl = document.getElementById('racikan-count');
            if (countEl) {
                countEl.textContent = `${visibleCount} racikan`;
            }
        }
    </script>
</body>
</html>
