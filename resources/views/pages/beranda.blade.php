<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Beranda Utama — TYP Herbal Drink</title>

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
        $shortName = explode(' ', trim($fullName))[0] ?: 'Rinaldi';
    @endphp

    <!-- Main Page Container (Fits all Windows & Mac desktop viewports cleanly) -->
    <div class="flex-1 w-full max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10 py-4 xl:py-5 flex flex-col justify-between">
        <div>
            <!-- Floating Pill Header Navbar -->
            <header class="w-full bg-white rounded-full border border-[#ebe6dc] px-6 sm:px-8 py-2.5 xl:py-3 flex items-center justify-between shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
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
                        class="bg-[#e3ece6] text-[#1f5135] font-bold px-5 py-2 rounded-full transition"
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
                        class="text-[#5c5953] hover:text-[#1e1e1c] font-medium px-4 py-2 rounded-full transition"
                    >
                        Orders
                    </a>
                </nav>

                <!-- Right: Interactive User Profile Dropdown & Bag Icon -->
                @include('partials.user-dropdown')
            </header>

            <!-- Greeting & Date Section -->
            <div class="mt-5 xl:mt-6 flex flex-col sm:flex-row sm:items-end justify-between gap-2 px-1">
                <div>
                    <h1 class="font-display text-2xl sm:text-[28px] xl:text-[32px] font-bold text-[#1e1e1c] tracking-tight leading-tight">
                        Selamat Datang, {{ $shortName }}
                    </h1>
                    <p class="text-xs text-[#8c867c] mt-0.5">
                        {{ $fullName }} · Saatnya memulai ritual baikmu.
                    </p>
                </div>
                <div id="beranda-realtime-date" class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#2b6346]">
                    {{ strtoupper(now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y')) }} &bull; {{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
                </div>
            </div>

            <!-- Main Featured Banner Card (Locked aspect ratio on 9.jpg so bottles are never cropped on any desktop browser) -->
            <section class="mt-4 rounded-[24px] overflow-hidden bg-[#e7efe9] border border-[#dce6df] flex flex-col lg:flex-row items-stretch">
                <!-- Left Banner Text -->
                <div class="flex-1 p-6 sm:p-8 xl:p-9 flex flex-col justify-center">
                    <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-[#24583c]">
                        PILIHAN SEGAR MINGGU INI
                    </p>
                    <h2 class="font-display text-2xl sm:text-3xl xl:text-[36px] font-bold text-[#245b3e] leading-[1.18] tracking-tight mt-2 max-w-[480px]">
                        Paket Segar Imunitas &amp; Detoks Alami
                    </h2>
                    <p class="text-xs sm:text-[13px] text-[#55695d] mt-3">
                        Dua kebaikan rimpang untuk menemani hari yang penuh energi.
                    </p>
                    <div class="mt-3.5 flex items-center gap-2 flex-wrap text-[10.5px]">
                        <span class="font-bold uppercase tracking-[0.05em] text-[#24583c]">RIMPANG LOKAL</span>
                        <span class="text-[#6e7d73]">&bull; Diperas dingin, diracik sepenuh hati</span>
                    </div>
                </div>

                <!-- Right Area: Gambar 9.jpg with locked proportional width & height across Windows/Mac -->
                <div class="w-full lg:w-[430px] xl:w-[460px] h-[235px] sm:h-[250px] lg:h-[255px] relative shrink-0 overflow-hidden">
                    <img
                        src="{{ asset('image/9.jpg') }}"
                        alt="Paket Segar Imunitas & Detoks Alami"
                        class="w-full h-full object-cover object-[50%_66%]"
                    >
                </div>
            </section>

            <!-- 3 Value Pillars Row -->
            <section class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4 xl:gap-5 px-1">
                <!-- Pillar 1 -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 xl:w-10 xl:h-10 rounded-full bg-[#eaf1ec] text-[#2b6346] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 20h10"></path>
                            <path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
                            <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"></path>
                            <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#24583c]">100% Rimpang Lokal</h3>
                        <p class="text-[11px] text-[#8c867c] mt-0.5">Dipilih dari kekayaan tanah Nusantara.</p>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 xl:w-10 xl:h-10 rounded-full bg-[#eaf1ec] text-[#2b6346] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"></path>
                            <path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#24583c]">Cold-Pressed Tanpa Pengawet</h3>
                        <p class="text-[11px] text-[#8c867c] mt-0.5">Diperas dingin, dijaga kebaikan alaminya.</p>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="flex items-center gap-3.5">
                    <div class="w-9 h-9 xl:w-10 xl:h-10 rounded-full bg-[#eaf1ec] text-[#2b6346] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
                            <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
                            <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
                            <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
                            <line x1="7" y1="12" x2="17" y2="12"></line>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#24583c]">Smart Batch Traceability</h3>
                        <p class="text-[11px] text-[#8c867c] mt-0.5">Kenali asal dan kesegaran setiap botol.</p>
                    </div>
                </div>
            </section>

            <!-- Product Section Header -->
            <section id="products" class="mt-6 xl:mt-7">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 px-1">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-[#24583c]">
                            KEBAIKAN DALAM SETIAP BOTOL
                        </p>
                        <h2 class="font-display text-2xl sm:text-[28px] font-bold text-[#1e1e1c] tracking-tight leading-tight mt-0.5">
                            Pilihan dari alam
                        </h2>
                    </div>
                    <div>
                        <a
                            href="{{ route('products') }}"
                            class="inline-flex items-center gap-2.5 rounded-full bg-[#2b6346] hover:bg-[#23523a] text-white text-xs font-semibold px-6 py-2.5 xl:py-3 transition shadow-xs"
                        >
                            <span>Jelajahi Konten Produk</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- 4 Product Cards Grid -->
                @php
                    $suggestedItems = [
                        [
                            'slug' => 'temulawak-honey',
                            'name' => 'Temulawak Honey',
                            'image' => '1.jpeg',
                            'position' => 'object-[47%_75%]',
                            'volume' => '250 ml',
                            'price' => 'Rp 25.000',
                        ],
                        [
                            'slug' => 'kunyit-asam-royal',
                            'name' => 'Kunyit Asam Royal',
                            'image' => '2.jpeg',
                            'position' => 'object-[48%_45%]',
                            'volume' => '250 ml',
                            'price' => 'Rp 15.000',
                        ],
                        [
                            'slug' => 'beras-kencur',
                            'name' => 'Beras Kencur Creamy',
                            'image' => '3.jpeg',
                            'position' => 'object-[58%_78%]',
                            'volume' => '250 ml',
                            'price' => 'Rp 16.000',
                        ],
                        [
                            'slug' => 'kunyit-asam-sirih',
                            'name' => 'Kunyit Asam Sirih',
                            'image' => '6.jpeg',
                            'position' => 'object-[42%_64%]',
                            'volume' => '250 ml',
                            'price' => 'Rp 18.000',
                        ],
                    ];
                @endphp
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($suggestedItems as $item)
                        <a href="{{ route('products', ['item' => $item['slug']]) }}" class="bg-white rounded-2xl border border-[#ece7dd] overflow-hidden flex h-[132px] xl:h-[138px] shadow-[0_1px_3px_rgba(0,0,0,0.02)] hover:border-[#2b6346] transition group">
                            <div class="w-[105px] xl:w-[112px] h-full relative shrink-0 overflow-hidden bg-[#f4efe6]">
                                <img
                                    src="{{ asset('image/' . $item['image']) }}"
                                    alt="{{ $item['name'] }}"
                                    class="w-full h-full object-cover {{ $item['position'] }} group-hover:scale-105 transition duration-500"
                                >
                            </div>
                            <div class="flex-1 p-4 flex flex-col justify-center">
                                <h3 class="font-display text-[16.5px] xl:text-[17px] font-semibold text-[#1e1e1c] group-hover:text-[#24583c] leading-snug transition">
                                    {{ $item['name'] }}
                                </h3>
                                <p class="text-[11px] text-[#9a948a] mt-1">{{ $item['volume'] }}</p>
                                <p class="text-xs font-bold text-[#24583c] mt-1.5">{{ $item['price'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Floating Chat Helper & Bottom Footer -->
        <div class="mt-6 xl:mt-8">
            <div class="flex items-center justify-end gap-3 mb-2.5">
                <button
                    type="button"
                    onclick="openSapaWelcomeModal()"
                    class="sapa-btn-smooth bg-white hover:bg-[#f4f1ea] border border-[#ece7dd] hover:border-[#2b6346]/40 shadow-sm rounded-2xl px-5 py-2 text-xs font-semibold text-[#2c2a27] cursor-pointer"
                >
                    Butuh bantuan? Tanya Sapa
                </button>
                <div class="relative inline-flex items-center justify-center">
                    <span class="sapa-pulse-ring absolute inset-0 rounded-full bg-[#2b6346] pointer-events-none"></span>
                    <button
                        type="button"
                        onclick="openSapaWelcomeModal()"
                        aria-label="Tanya Sapa"
                        class="sapa-btn-smooth relative w-10 h-10 xl:w-11 xl:h-11 rounded-full bg-[#2b6346] hover:bg-[#23523a] text-white flex items-center justify-center shadow-md hover:shadow-lg cursor-pointer"
                    >
                        <svg class="w-4 h-4 xl:w-5 xl:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            <line x1="9" y1="9" x2="15" y2="9"></line>
                            <line x1="9" y1="13" x2="13" y2="13"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Footer Bar -->
            <footer class="pt-3.5 border-t border-[#e8e2d7] flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px]">
                <div class="text-[#8c867c]">&copy; <span id="beranda-realtime-year">{{ now()->year }}</span> TYP Herbal Drink</div>
                <div class="text-[#8c867c]">Kebaikan rimpang. Ritual yang berkelanjutan.</div>
                <div class="font-bold uppercase tracking-[0.05em] text-[#24583c]">BERAKAR DI INDONESIA</div>
            </footer>
        </div>
    </div>

    @include('partials.sapa-ai-widget')

    <script>
        (function initBerandaRealtimeClock() {
            const HARI = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
            const BULAN = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];

            function tick() {
                const now = new Date();
                const hari = HARI[now.getDay()];
                const tgl = String(now.getDate()).padStart(2, '0');
                const bln = BULAN[now.getMonth()];
                const thn = now.getFullYear();
                const jam = String(now.getHours()).padStart(2, '0');
                const mnt = String(now.getMinutes()).padStart(2, '0');
                const dtk = String(now.getSeconds()).padStart(2, '0');

                const el = document.getElementById('beranda-realtime-date');
                if (el) {
                    el.textContent = `${hari}, ${tgl} ${bln} ${thn} • ${jam}:${mnt}:${dtk} WIB`;
                }
                const yr = document.getElementById('beranda-realtime-year');
                if (yr) {
                    yr.textContent = String(thn);
                }
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
</body>
</html>
