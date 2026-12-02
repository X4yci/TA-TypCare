@extends('layouts.admin')

@section('title', 'Dashboard Operasional — TYP-Care Backoffice')
@section('breadcrumb', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-[25px] sm:text-[27px] font-bold text-[#18221b] tracking-tight leading-tight">Dashboard operasional</h2>
            <p class="text-[13.5px] text-[#6e736b] mt-1">Pantau pesanan, catat produksi, dan jaga kualitas stok jamu Anda.</p>
        </div>
        <div>
            <a href="{{ route('admin.orders') }}" class="bg-[#d86b43] hover:bg-[#c35b35] text-white font-semibold text-[13px] px-4 py-2.5 rounded-lg inline-flex items-center gap-2.5 shadow-2xs transition">
                <span>Lihat pesanan</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mt-5">
        <!-- Card 1: Total pendapatan lunas -->
        <a href="{{ route('admin.reports') }}" class="block bg-white hover:bg-[#faf9f5] rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-medium text-[#6e736b]">Total pendapatan lunas</span>
                <span class="w-7 h-7 rounded-md bg-[#e8f3ec] text-[#25633d] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                        <circle cx="12" cy="12" r="2.5"></circle>
                        <path d="M6 12h.01M18 12h.01"></path>
                    </svg>
                </span>
            </div>
            <p id="kpi-paid-revenue" class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug">Rp 0</p>
            <p class="text-[11px] text-[#8c9188] mt-1.5">Terverifikasi payment gateway</p>
        </a>

        <!-- Card 2: Pesanan masuk aktif -->
        <a href="{{ route('admin.orders') }}" class="block bg-white hover:bg-[#faf9f5] rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-medium text-[#6e736b]">Pesanan masuk aktif</span>
                <span class="w-7 h-7 rounded-md bg-[#e8f3ec] text-[#25633d] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
            </div>
            <p class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug"><span id="kpi-active-orders">0</span> Pesanan</p>
            <p class="text-[11px] text-[#8c9188] mt-1.5">Perlu diproses / dalam pengiriman</p>
        </a>

        <!-- Card 3: Stok botol layak jual -->
        <button type="button" onclick="filterBatches('sellable')" class="text-left bg-white hover:bg-[#faf9f5] rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition cursor-pointer">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-medium text-[#6e736b]">Stok botol layak jual</span>
                <span class="w-7 h-7 rounded-md bg-[#e8f3ec] text-[#25633d] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </span>
            </div>
            <p class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug"><span id="kpi-sellable-bottles">0</span> Botol</p>
            <p class="text-[11px] text-[#8c9188] mt-1.5">Lolos filter kedaluwarsa H-3</p>
        </button>

        <!-- Card 4: Peringatan batch -->
        <button type="button" onclick="openAttentionBatchModal()" class="text-left bg-white hover:bg-[#faf9f5] rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition cursor-pointer">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-medium text-[#6e736b]">Peringatan batch</span>
                <span class="w-7 h-7 rounded-md bg-[#fdf0e5] text-[#c05621] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </span>
            </div>
            <p class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug"><span id="kpi-alert-batches">0</span> Batch</p>
            <p id="kpi-alert-detail" class="text-[11px] text-[#8c9188] mt-1.5">0 warning · 0 terkunci H-3</p>
        </button>
    </div>

    <!-- Warning Callout Banner -->
    <div id="attention-banner-box" class="mt-4 bg-[#fdf3e7] border border-[#f2d2b1] rounded-xl px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <svg class="w-5 h-5 text-[#b45309] shrink-0 mt-0.5 sm:mt-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <div>
                <h3 id="banner-title" class="text-[13.5px] font-bold text-[#9c4221] leading-snug">Belum ada peringatan batch</h3>
                <p id="banner-desc" class="text-xs text-[#7c5e45] mt-0.5">
                    Belum ada batch produksi atau pesanan masuk. Catat produksi harian untuk mulai mengisi antrean stok FEFO.
                </p>
            </div>
        </div>
        <button type="button" onclick="openAttentionBatchModal()" class="bg-white hover:bg-[#faf8f4] text-[#272d28] border border-[#e3d2c1] rounded-lg px-3.5 py-2 text-xs font-semibold inline-flex items-center gap-1.5 self-start sm:self-center shrink-0 transition cursor-pointer shadow-2xs">
            <span>Tinjau batch</span>
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </button>
    </div>

    <!-- Main 2-Column Section: Catat Produksi Harian & Antrean Stok FEFO -->
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Left Column: Catat Produksi Harian -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-[#e6e2d8] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-[16px] font-bold text-[#18221b]">Catat produksi harian</h3>
                        <p class="text-xs text-[#7a7f76] mt-0.5">Tambahkan batch baru ke stok.</p>
                    </div>
                </div>

                <form id="production-form" onsubmit="handleAddBatch(event)" class="mt-4 space-y-3.5">
                    <!-- Varian Produk -->
                    <div>
                        <label for="product-variant" class="block text-xs font-semibold text-[#4a4f47] mb-1.5">Varian produk</label>
                        <div class="relative">
                            <select id="product-variant" onchange="updateBatchCodePreview()" class="w-full appearance-none bg-white border border-[#dedad0] rounded-lg px-3.5 py-2.5 pr-9 text-[13px] text-[#18221b] font-medium focus:outline-none focus:border-[#1f4b31]">
                                <option value="Kunyit Asam Royal" data-prefix="KA" selected>Kunyit Asam Royal · 250 ml</option>
                                <option value="Beras Kencur Creamy" data-prefix="BK">Beras Kencur Creamy · 250 ml</option>
                                <option value="Temulawak Honey" data-prefix="TW">Temulawak Honey · 500 ml</option>
                                <option value="Kunyit Asam Sirih" data-prefix="KS">Kunyit Asam Sirih · 250 ml</option>
                                <option value="Jeruk Nipis Gula Batu" data-prefix="JN">Jeruk Nipis Gula Batu · 250 ml</option>
                                <option value="Kunyit Asam Sirih Pinang Manjakani" data-prefix="KP">Kunyit Asam Sirih Pinang Manjakani · 250 ml</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-[#6e736b]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Kode Batch -->
                    <div>
                        <label for="batch-code" class="block text-xs font-semibold text-[#4a4f47] mb-1.5">Kode batch</label>
                        <input
                            type="text"
                            id="batch-code"
                            value="BATCH-KA-20261112-01"
                            readonly
                            onclick="openFillBatchProductionModal()"
                            class="w-full font-mono-code text-xs bg-[#faf9f5] border border-[#e6e2d8] rounded-lg px-3.5 py-2.5 text-[#3b4039] focus:outline-none cursor-pointer"
                        >
                    </div>

                    <!-- Tanggal Produksi & Kedaluwarsa (Real-Time Validated) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="prod-date" class="block text-xs font-semibold text-[#4a4f47] mb-1.5">Tanggal produksi</label>
                            <div class="relative flex items-center">
                                <input
                                    type="text"
                                    id="prod-date"
                                    value="{{ now()->timezone('Asia/Jakarta')->format('d/m/Y') }}"
                                    placeholder="DD/MM/YYYY"
                                    oninput="validateRealtimeDates()"
                                    class="w-full bg-white border border-[#dedad0] rounded-lg pl-3 pr-8 py-2 text-[13px] text-[#18221b] focus:outline-none focus:border-[#1f4b31]"
                                >
                                <svg class="w-3.5 h-3.5 text-[#6e736b] absolute right-2.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label for="exp-date" class="block text-xs font-semibold text-[#4a4f47] mb-1.5">Kedaluwarsa</label>
                            <div class="relative flex items-center">
                                <input
                                    type="text"
                                    id="exp-date"
                                    value="{{ now()->timezone('Asia/Jakarta')->addDays(16)->format('d/m/Y') }}"
                                    placeholder="DD/MM/YYYY"
                                    oninput="validateRealtimeDates()"
                                    class="w-full bg-white border border-[#dedad0] rounded-lg pl-3 pr-8 py-2 text-[13px] text-[#18221b] focus:outline-none focus:border-[#1f4b31]"
                                >
                                <svg class="w-3.5 h-3.5 text-[#6e736b] absolute right-2.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <p id="date-validation-msg" class="hidden text-[11px] font-medium text-[#c53030]"></p>

                    <!-- Jumlah Produksi (Clicking opens "Isi batch produksi" modal if 0, or allows direct input) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="prod-qty" class="block text-xs font-semibold text-[#4a4f47]">Jumlah produksi</label>
                            <button type="button" onclick="openFillBatchProductionModal()" class="text-[11px] font-semibold text-[#1e5631] hover:underline cursor-pointer">
                                Isi contoh batch
                            </button>
                        </div>
                        <div onclick="openFillBatchProductionModal()" class="flex items-center bg-white border border-[#dedad0] rounded-lg px-3.5 py-2 focus-within:border-[#1f4b31] cursor-pointer">
                            <input
                                type="number"
                                id="prod-qty"
                                value="0"
                                min="0"
                                class="w-full text-[13px] text-[#18221b] font-medium focus:outline-none cursor-pointer"
                            >
                            <span class="text-xs text-[#8c9188] ml-2 select-none">botol</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit" class="w-full bg-[#d86b43] hover:bg-[#c35b35] text-white font-semibold text-[13px] py-2.5 px-4 rounded-lg inline-flex items-center justify-center gap-2 transition cursor-pointer shadow-2xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            <span>Simpan batch &amp; tambah stok</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footnote -->
            <div class="flex items-center gap-1.5 text-[11px] text-[#7a7f76] pt-3.5">
                <svg class="w-3.5 h-3.5 text-[#5b6158] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Urutan FEFO dihitung otomatis.</span>
            </div>
        </div>

        <!-- Right Column: Antrean Stok FEFO -->
        <div id="fefo-queue-card" class="lg:col-span-8 bg-white rounded-xl border border-[#e6e2d8] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between">
            <div>
                <!-- Header Row -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <h3 class="text-[16px] font-bold text-[#18221b]">Antrean stok FEFO</h3>
                        <p class="text-xs text-[#7a7f76] mt-0.5">Batch terdekat kedaluwarsa keluar lebih dulu.</p>
                    </div>
                    <button
                        type="button"
                        onclick="openFefoOrderModal()"
                        class="border border-[#e6e2d8] bg-[#faf9f5] hover:bg-[#f0eee8] text-[#3b4039] text-xs font-medium px-3 py-1.5 rounded-lg inline-flex items-center gap-1.5 self-start shrink-0 transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 text-[#5a6057]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 16 4 4 4-4"></path>
                            <path d="M7 20V4"></path>
                            <path d="M11 4h10"></path>
                            <path d="M11 8h7"></path>
                            <path d="M11 12h4"></path>
                        </svg>
                        <span>Kedaluwarsa terdekat</span>
                    </button>
                </div>

                <!-- Filter Tabs -->
                <div class="flex items-center gap-1.5 mt-4 mb-3.5 flex-wrap">
                    <button type="button" id="tab-all" onclick="filterBatches('all')" class="bg-[#e6f0e9] text-[#1d5131] font-semibold text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-2 transition cursor-pointer">
                        <span>Semua batch</span>
                        <span id="count-all" class="font-bold">4</span>
                    </button>
                    <button type="button" id="tab-sellable" onclick="filterBatches('sellable')" class="text-[#6e736b] hover:bg-[#f5f2eb] font-medium text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-2 transition cursor-pointer">
                        <span>Layak jual</span>
                        <span id="count-sellable">3</span>
                    </button>
                    <button type="button" id="tab-locked" onclick="filterBatches('locked')" class="text-[#6e736b] hover:bg-[#f5f2eb] font-medium text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-2 transition cursor-pointer">
                        <span>Terkunci</span>
                        <span id="count-locked">1</span>
                    </button>
                </div>

                <!-- FEFO Queue Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#faf9f5] border-y border-[#ece8df] text-[11px] font-medium text-[#7a7f76]">
                                <th class="py-2.5 pl-3 pr-2 w-10">#</th>
                                <th class="py-2.5 px-3">Produk / kode batch</th>
                                <th class="py-2.5 px-3">Produksi</th>
                                <th class="py-2.5 px-3">Kedaluwarsa</th>
                                <th class="py-2.5 px-3">Sisa hari</th>
                                <th class="py-2.5 px-3">Stok</th>
                                <th class="py-2.5 pl-3 pr-3">Status kelayakan</th>
                            </tr>
                        </thead>
                        <tbody id="fefo-table-body" class="divide-y divide-[#ece8df] text-xs">
                            <!-- Rendered by JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card Footer Summary -->
            <div class="pt-3.5 mt-2 border-t border-[#ece8df] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <svg class="w-3.5 h-3.5 text-[#1e6f3d] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span id="footer-sellable-text" class="font-semibold text-[#1e6f3d]">34 botol layak jual</span>
                    <span class="text-[#b5b0a6] mx-0.5">·</span>
                    <span id="footer-locked-text" class="text-[#7a7f76]">6 botol terkunci dikecualikan dari katalog</span>
                </div>
                <div id="footer-batch-count" class="text-[#7a7f76]">
                    4 batch
                </div>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 1: Urutan stok FEFO (media_1795780591662_29c3b522.png)        -->
    <!-- =================================================================== -->
    <div id="fefo-order-modal" onclick="if(event.target === this) closeFefoOrderModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <h3 class="text-[24px] sm:text-[26px] font-bold text-[#143d23] tracking-tight leading-snug">
                Urutan stok FEFO
            </h3>
            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Batch diurutkan dari tanggal kedaluwarsa terdekat. Urutan ini dijaga agar pengeluaran stok mengikuti First Expired, First Out.
            </p>

            <div class="mt-6 bg-[#eaf0eb] rounded-xl px-5 py-4 text-[15px] font-bold text-[#143d23] flex items-center gap-2.5">
                <span>&#10003;</span>
                <span>Kedaluwarsa terdekat · aktif</span>
            </div>

            <button
                type="button"
                onclick="closeFefoOrderModal()"
                class="mt-3.5 w-full bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Tutup
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 2: Isi batch produksi (media_1795781712105_e8b2a5b6.png)      -->
    <!-- =================================================================== -->
    <div id="fill-batch-modal" onclick="if(event.target === this) closeFillBatchProductionModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Isi batch produksi
                </h3>
                <button
                    type="button"
                    onclick="closeFillBatchProductionModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Pilih jumlah contoh untuk mencoba penambahan stok.
            </p>

            <div class="mt-5 bg-[#f1f4f1] rounded-2xl p-5">
                <h4 id="fill-batch-product-title" class="text-[18px] font-bold text-[#143d23]">Kunyit Asam · 250 ml</h4>
                <p id="fill-batch-code-text" class="text-[14px] text-[#5e645d] mt-1">BATCH-KA-20261112-01</p>

                <p id="fill-batch-prod-date" class="text-[15px] text-[#18221b] mt-3.5">Produksi: 12 Nov 2026</p>
                <p id="fill-batch-exp-date" class="text-[15px] text-[#18221b] mt-1.5">Kedaluwarsa: 28 Nov 2026 · sisa 16 hari</p>

                <p class="text-[13.5px] font-medium text-[#1e5631] mt-3">
                    Layak jual · otomatis masuk antrean FEFO
                </p>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <button
                    type="button"
                    onclick="selectSampleBatchQty(20)"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Pilih 20 botol
                </button>
                <button
                    type="button"
                    onclick="selectSampleBatchQty(40)"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Pilih 40 botol
                </button>
            </div>

            <div class="mt-5 space-y-1.5 text-[13.5px] text-[#5e645d]">
                <p>Kode unik dan tanggal memakai skenario demo yang sama.</p>
                <p>Klik Simpan batch di dashboard untuk menambah stok.</p>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 3: Batch berhasil disimpan (media_1795780593188_6af65dde.png) -->
    <!-- =================================================================== -->
    <div id="batch-saved-modal" onclick="if(event.target === this) closeBatchSavedModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[24px] sm:text-[26px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Batch berhasil disimpan
                </h3>
                <button
                    type="button"
                    onclick="closeBatchSavedModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Stok layak jual sudah bertambah sesuai jumlah produksi.
            </p>

            <div class="mt-5 bg-[#f1f4f1] rounded-2xl p-5">
                <p class="text-[14px] text-[#687069]">Jumlah produksi</p>
                <div class="mt-2 flex items-baseline gap-6">
                    <span id="saved-batch-qty" class="text-[24px] font-bold text-[#143d23] leading-none">0</span>
                    <span id="saved-batch-code-label" class="text-[15px] text-[#5e645d]">botol · batch KA-20261112-01</span>
                </div>
            </div>

            <button
                type="button"
                onclick="closeBatchSavedModal()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Kembali ke dashboard
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 3B: Batch belum dapat disimpan (media_1795805339194_a4f8d604) -->
    <!-- =================================================================== -->
    <div id="batch-cannot-save-modal" onclick="if(event.target === this) closeBatchCannotSaveModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Batch belum dapat disimpan
                </h3>
                <button
                    type="button"
                    onclick="closeBatchCannotSaveModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Jumlah produksi harus lebih dari 0. Kode batch demo hanya bisa disimpan satu kali; gunakan Reset data demo untuk mengulang setelah berhasil.
            </p>

            <button
                type="button"
                onclick="handleCompleteBatchFromCannotSave()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Lengkapi isian batch
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 4: Batch yang perlu perhatian (media_1795780593200_952e04f3)  -->
    <!-- =================================================================== -->
    <div id="attention-batch-modal" onclick="if(event.target === this) closeAttentionBatchModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[580px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[24px] sm:text-[26px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Batch yang perlu perhatian
                </h3>
                <button
                    type="button"
                    onclick="closeAttentionBatchModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p id="attention-modal-subtitle" class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Data demo per 12 November 2026 · penguncian mengikuti aturan H-3.
            </p>

            <!-- Locked Batch Alert Box -->
            <div class="mt-5 bg-[#fdf0f0] rounded-2xl p-5">
                <h4 id="attention-locked-title" class="text-[17px] font-bold text-[#a82323]">
                    Terkunci H-3 · Kunyit Asam
                </h4>
                <p id="attention-locked-meta" class="text-[14px] text-[#7a3e3e] mt-1.5">
                    BATCH-KA-20261107-01 · 6 botol · kedaluwarsa 14 Nov
                </p>
                <p id="attention-locked-desc" class="text-[14px] text-[#7a3e3e] mt-1.5">
                    Sisa 2 hari. Tidak dapat dipesan dan harus dipisahkan dari stok jual.
                </p>
            </div>

            <!-- Warning Batch Alert Box -->
            <div class="mt-3.5 bg-[#fdf6e7] rounded-2xl p-5">
                <h4 id="attention-warning-title" class="text-[17px] font-bold text-[#8c4b14]">
                    Warning H-6 · Beras Kencur
                </h4>
                <p id="attention-warning-meta" class="text-[14px] text-[#78512a] mt-1.5">
                    BATCH-BK-20261111-01 · kedaluwarsa 18 Nov
                </p>
                <p id="attention-warning-desc" class="text-[14px] text-[#78512a] mt-1.5">
                    Masih layak jual. Prioritas keluar #1 (FEFO) saat checkout.
                </p>
            </div>

            <button
                type="button"
                onclick="showAttentionBatchesInTable()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Tampilkan batch perhatian
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const MONTHS_SHORT_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const MONTHS_LONG_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function addDaysToDate(baseDate, days) {
        const d = new Date(baseDate.getFullYear(), baseDate.getMonth(), baseDate.getDate());
        d.setDate(d.getDate() + days);
        return d;
    }

    function formatShortDate(dateObj) {
        const d = String(dateObj.getDate()).padStart(2, '0');
        const m = MONTHS_SHORT_ID[dateObj.getMonth()] || 'Nov';
        const y = String(dateObj.getFullYear()).slice(-2);
        return `${d} ${m} ${y}`;
    }

    function formatMedDate(dateObj) {
        const d = String(dateObj.getDate()).padStart(2, '0');
        const m = MONTHS_SHORT_ID[dateObj.getMonth()] || 'Nov';
        const y = dateObj.getFullYear();
        return `${d} ${m} ${y}`;
    }

    function formatDayMonth(dateObj) {
        const d = String(dateObj.getDate()).padStart(2, '0');
        const m = MONTHS_SHORT_ID[dateObj.getMonth()] || 'Nov';
        return `${d} ${m}`;
    }

    function formatSlashDate(dateObj) {
        const d = String(dateObj.getDate()).padStart(2, '0');
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const y = dateObj.getFullYear();
        return `${d}/${m}/${y}`;
    }

    function formatCompactYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}${m}${d}`;
    }

    function loadStoredBatches() {
        try {
            return JSON.parse(localStorage.getItem('typ_herbal_admin_batches') || '[]');
        } catch (e) {
            return [];
        }
    }

    function saveStoredBatches(list) {
        localStorage.setItem('typ_herbal_admin_batches', JSON.stringify(list));
    }

    function refreshOrderKpisOnDashboard() {
        let orders = [];
        try {
            orders = JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
        } catch (e) {
            orders = [];
        }

        const validOrders = orders.filter(o => o.shippingStatus !== 'Dibatalkan');
        const activeOrders = orders.filter(o => o.shippingStatus !== 'Dibatalkan' && o.shippingStatus !== 'Selesai');
        const paidRevenue = validOrders.reduce((sum, o) => sum + Number(o.grandTotal || o.subtotal || 0), 0);

        const revEl = document.getElementById('kpi-paid-revenue');
        if (revEl) revEl.textContent = 'Rp ' + paidRevenue.toLocaleString('id-ID');

        const activeEl = document.getElementById('kpi-active-orders');
        if (activeEl) activeEl.textContent = String(activeOrders.length);
    }

    let batches = loadStoredBatches();
    let currentFilter = 'all';
    let demoBatchSaved = false;

    function toggleMobileSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function parseSlashDate(dateStr) {
        if (!dateStr) return null;
        const parts = dateStr.trim().split('/');
        if (parts.length !== 3) return null;

        const day = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10);
        const year = parseInt(parts[2], 10);

        if (isNaN(day) || isNaN(month) || isNaN(year)) return null;
        if (year < 2020 || year > 2100 || month < 1 || month > 12 || day < 1 || day > 31) return null;

        const dateObj = new Date(year, month - 1, day);
        if (
            dateObj.getFullYear() !== year ||
            dateObj.getMonth() !== month - 1 ||
            dateObj.getDate() !== day
        ) {
            return null;
        }
        return dateObj;
    }

    function updateBatchCodePreview() {
        const select = document.getElementById('product-variant');
        const selectedOption = select.options[select.selectedIndex];
        const prefix = selectedOption.getAttribute('data-prefix') || 'KA';
        const prodDateObj = parseSlashDate(document.getElementById('prod-date')?.value) || new Date();
        const ymd = formatCompactYmd(prodDateObj);
        document.getElementById('batch-code').value = `BATCH-${prefix}-${ymd}-01`;
    }

    function validateRealtimeDates() {
        const prodInput = document.getElementById('prod-date');
        const expInput = document.getElementById('exp-date');
        const msgEl = document.getElementById('date-validation-msg');

        const prodObj = parseSlashDate(prodInput.value);
        const expObj = parseSlashDate(expInput.value);

        if (!prodObj) {
            msgEl.textContent = 'Format Tanggal Produksi tidak valid (gunakan DD/MM/YYYY dengan tanggal, bulan 01-12, & tahun yang benar).';
            msgEl.classList.remove('hidden');
            prodInput.classList.add('border-[#c53030]');
            return false;
        }
        prodInput.classList.remove('border-[#c53030]');

        if (!expObj) {
            msgEl.textContent = 'Format Tanggal Kedaluwarsa tidak valid (gunakan DD/MM/YYYY dengan tanggal, bulan 01-12, & tahun yang benar).';
            msgEl.classList.remove('hidden');
            expInput.classList.add('border-[#c53030]');
            return false;
        }

        if (expObj <= prodObj) {
            msgEl.textContent = 'Tanggal Kedaluwarsa harus lebih besar dari Tanggal Produksi.';
            msgEl.classList.remove('hidden');
            expInput.classList.add('border-[#c53030]');
            return false;
        }

        expInput.classList.remove('border-[#c53030]');
        msgEl.classList.add('hidden');
        updateBatchCodePreview();
        return true;
    }

    function filterBatches(filter) {
        currentFilter = filter;
        const tabIds = ['all', 'sellable', 'locked'];
        tabIds.forEach(id => {
            const btn = document.getElementById(`tab-${id}`);
            if (!btn) return;
            if (id === filter) {
                btn.className = 'bg-[#e6f0e9] text-[#1d5131] font-semibold text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-2 transition cursor-pointer';
            } else {
                btn.className = 'text-[#6e736b] hover:bg-[#f5f2eb] font-medium text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-2 transition cursor-pointer';
            }
        });
        renderBatches();
    }

    function renderBatches() {
        batches.sort((a, b) => a.daysLeft - b.daysLeft);

        let fefoQueueIndex = 0;
        let sellableBottles = 0;
        let lockedBottles = 0;
        let sellableCount = 0;
        let lockedCount = 0;
        let warningCount = 0;

        const rowsHtml = [];

        batches.forEach(batch => {
            const isLocked = batch.daysLeft <= 3;
            const isWarning = !isLocked && batch.daysLeft <= 7;

            if (isLocked) {
                lockedCount++;
                lockedBottles += batch.stock;
            } else {
                sellableCount++;
                sellableBottles += batch.stock;
                fefoQueueIndex++;
                if (isWarning) warningCount++;
            }

            if (currentFilter === 'sellable' && isLocked) return;
            if (currentFilter === 'locked' && !isLocked) return;
            if (currentFilter === 'attention' && !isLocked && !isWarning) return;

            const isFirstPriority = !isLocked && fefoQueueIndex === 1;
            const rowBgClass = isFirstPriority
                ? 'bg-[#fffcf5] hover:bg-[#fef9ec] transition'
                : 'hover:bg-[#faf9f5]/60 transition';

            const queueLabel = isLocked
                ? '<span class="text-[#9a9e96] font-medium">&mdash;</span>'
                : `<span class="${isFirstPriority ? 'font-bold text-[#18221b]' : 'font-medium text-[#6e736b]'}">#${fefoQueueIndex}</span>`;

            let daysClass = 'font-medium text-[#4a4f47]';
            if (isLocked) daysClass = 'font-bold text-[#c53030]';
            else if (isWarning) daysClass = 'font-bold text-[#b45309]';

            let statusBadge = '';
            let statusSubtext = '';

            if (isLocked) {
                statusBadge = `<span class="inline-block bg-[#fde8e8] text-[#b91c1c] text-[11px] font-semibold px-2.5 py-0.5 rounded-md">Terkunci otomatis H-3</span>`;
                statusSubtext = `<div class="text-[11px] text-[#8c9188] mt-1">Tidak masuk stok katalog</div>`;
            } else if (isWarning) {
                statusBadge = `<span class="inline-block bg-[#fef3c7] text-[#b45309] text-[11px] font-semibold px-2.5 py-0.5 rounded-md">Warning H-${batch.daysLeft}</span>`;
                statusSubtext = isFirstPriority
                    ? `<div class="text-[11px] font-bold text-[#18221b] mt-1">Prioritas keluar #1 (FEFO)</div>`
                    : `<div class="text-[11px] text-[#8c9188] mt-1">Antrean FEFO #${fefoQueueIndex}</div>`;
            } else {
                statusBadge = `<span class="inline-block bg-[#e6f4ea] text-[#1e6f3d] text-[11px] font-semibold px-2.5 py-0.5 rounded-md">Layak jual</span>`;
                statusSubtext = isFirstPriority
                    ? `<div class="text-[11px] font-bold text-[#18221b] mt-1">Prioritas keluar #1 (FEFO)</div>`
                    : `<div class="text-[11px] text-[#8c9188] mt-1">Antrean FEFO #${fefoQueueIndex}</div>`;
            }

            rowsHtml.push(`
                <tr class="${rowBgClass}">
                    <td class="py-3.5 pl-3 pr-2">${queueLabel}</td>
                    <td class="py-3.5 px-3">
                        <div class="font-bold text-[13.5px] text-[#18221b]">${batch.product}</div>
                        <div class="font-mono-code text-[11px] text-[#8c9188] mt-0.5">${batch.code}</div>
                    </td>
                    <td class="py-3.5 px-3 text-[#6e736b]">${batch.prodDateDisplay}</td>
                    <td class="py-3.5 px-3 font-semibold text-[#18221b]">${batch.expDateDisplay}</td>
                    <td class="py-3.5 px-3 ${daysClass}">${batch.daysLeft} hari</td>
                    <td class="py-3.5 px-3 font-bold text-[13.5px] text-[#18221b]">${batch.stock}</td>
                    <td class="py-3.5 pl-3 pr-3">
                        ${statusBadge}
                        ${statusSubtext}
                    </td>
                </tr>
            `);
        });

        document.getElementById('fefo-table-body').innerHTML = rowsHtml.length
            ? rowsHtml.join('')
            : `<tr><td colspan="7" class="py-8 text-center text-xs text-[#8c9188]">Belum ada batch produksi tercatat. Catat produksi harian untuk menambah stok.</td></tr>`;

        document.getElementById('count-all').textContent = batches.length;
        document.getElementById('count-sellable').textContent = sellableCount;
        document.getElementById('count-locked').textContent = lockedCount;

        document.getElementById('kpi-sellable-bottles').textContent = sellableBottles;
        document.getElementById('kpi-alert-batches').textContent = warningCount + lockedCount;
        document.getElementById('kpi-alert-detail').textContent = `${warningCount} warning · ${lockedCount} terkunci H-3`;

        const totalAlerts = warningCount + lockedCount;
        const bannerTitleEl = document.getElementById('banner-title');
        const bannerDescEl = document.getElementById('banner-desc');
        if (bannerTitleEl && bannerDescEl) {
            if (totalAlerts === 0) {
                bannerTitleEl.textContent = 'Belum ada peringatan batch';
                bannerDescEl.textContent = batches.length === 0
                    ? 'Belum ada batch produksi atau pesanan masuk. Catat produksi harian untuk mulai mengisi antrean stok FEFO.'
                    : 'Seluruh batch produksi saat ini berstatus layak jual (> H-7).';
            } else {
                bannerTitleEl.textContent = `${totalAlerts} batch perlu perhatian Anda`;
                bannerDescEl.textContent = `${lockedCount} batch terkunci H-3 tidak tampil di katalog. Prioritaskan ${warningCount} batch warning untuk pesanan berikutnya.`;
            }
        }

        document.getElementById('footer-sellable-text').textContent = `${sellableBottles} botol layak jual`;
        document.getElementById('footer-locked-text').textContent = `${lockedBottles} botol terkunci dikecualikan dari katalog`;
        document.getElementById('footer-batch-count').textContent = `${batches.length} batch`;
        refreshOrderKpisOnDashboard();
    }

    // Modal 1: Urutan stok FEFO
    function openFefoOrderModal() {
        const modal = document.getElementById('fefo-order-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeFefoOrderModal() {
        const modal = document.getElementById('fefo-order-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Modal 2: Isi batch produksi (media_1795781712105_e8b2a5b6.png)
    function openFillBatchProductionModal() {
        const select = document.getElementById('product-variant');
        const product = select.value || 'Kunyit Asam';
        const code = document.getElementById('batch-code').value || 'BATCH-KA-20261112-01';
        const prodObj = parseSlashDate(document.getElementById('prod-date').value) || new Date();
        const expObj = parseSlashDate(document.getElementById('exp-date').value) || addDaysToDate(prodObj, 16);
        const diffDays = Math.max(0, Math.round((expObj - prodObj) / (1000 * 60 * 60 * 24)));

        document.getElementById('fill-batch-product-title').textContent = `${product} · 250 ml`;
        document.getElementById('fill-batch-code-text').textContent = code;
        document.getElementById('fill-batch-prod-date').textContent = `Produksi: ${formatMedDate(prodObj)}`;
        document.getElementById('fill-batch-exp-date').textContent = `Kedaluwarsa: ${formatMedDate(expObj)} · sisa ${diffDays} hari`;

        const modal = document.getElementById('fill-batch-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeFillBatchProductionModal() {
        const modal = document.getElementById('fill-batch-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function selectSampleBatchQty(qty) {
        document.getElementById('prod-qty').value = String(qty);
        closeFillBatchProductionModal();
    }

    // Modal 3: Batch berhasil disimpan
    function openBatchSavedModal(qty, fullBatchCode) {
        const shortBatch = fullBatchCode.replace(/^BATCH-/, '');
        document.getElementById('saved-batch-qty').textContent = String(qty);
        document.getElementById('saved-batch-code-label').textContent = `botol · batch ${shortBatch}`;

        const modal = document.getElementById('batch-saved-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBatchSavedModal() {
        const modal = document.getElementById('batch-saved-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Modal 3B: Batch belum dapat disimpan
    function openBatchCannotSaveModal() {
        const modal = document.getElementById('batch-cannot-save-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBatchCannotSaveModal() {
        const modal = document.getElementById('batch-cannot-save-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function handleCompleteBatchFromCannotSave() {
        closeBatchCannotSaveModal();
        if (!demoBatchSaved) {
            openFillBatchProductionModal();
        }
    }

    // Modal 4: Batch yang perlu perhatian
    function openAttentionBatchModal() {
        const today = new Date();
        const dateLongStr = `${String(today.getDate()).padStart(2, '0')} ${MONTHS_LONG_ID[today.getMonth()]} ${today.getFullYear()}`;
        document.getElementById('attention-modal-subtitle').textContent =
            `Data demo per ${dateLongStr} · penguncian mengikuti aturan H-3.`;

        const lockedBatch = batches.find(b => b.daysLeft <= 3);
        const warningBatch = batches.find(b => b.daysLeft > 3 && b.daysLeft <= 7);

        if (lockedBatch) {
            document.getElementById('attention-locked-title').textContent = `Terkunci H-3 · ${lockedBatch.product}`;
            document.getElementById('attention-locked-meta').textContent =
                `${lockedBatch.code} · ${lockedBatch.stock} botol · kedaluwarsa ${lockedBatch.expDayMonth || lockedBatch.expDateDisplay}`;
            document.getElementById('attention-locked-desc').textContent =
                `Sisa ${lockedBatch.daysLeft} hari. Tidak dapat dipesan dan harus dipisahkan dari stok jual.`;
        } else {
            document.getElementById('attention-locked-title').textContent = '0 batch terkunci H-3';
            document.getElementById('attention-locked-meta').textContent = 'Belum ada batch yang memasuki batas penguncian H-3.';
            document.getElementById('attention-locked-desc').textContent = 'Batch yang tersisa <= 3 hari otomatis tampil di sini.';
        }

        if (warningBatch) {
            document.getElementById('attention-warning-title').textContent = `Warning H-${warningBatch.daysLeft} · ${warningBatch.product}`;
            document.getElementById('attention-warning-meta').textContent =
                `${warningBatch.code} · kedaluwarsa ${warningBatch.expDayMonth || warningBatch.expDateDisplay}`;
            document.getElementById('attention-warning-desc').textContent =
                `Masih layak jual. Prioritas keluar #1 (FEFO) saat checkout.`;
        } else {
            document.getElementById('attention-warning-title').textContent = '0 batch warning';
            document.getElementById('attention-warning-meta').textContent = 'Belum ada batch dengan peringatan H-6.';
            document.getElementById('attention-warning-desc').textContent = 'Batch prioritas FEFO akan otomatis ditandai di sini.';
        }

        const modal = document.getElementById('attention-batch-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAttentionBatchModal() {
        const modal = document.getElementById('attention-batch-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function showAttentionBatchesInTable() {
        closeAttentionBatchModal();
        filterBatches('attention');
        document.getElementById('fefo-queue-card')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function handleAddBatch(event) {
        event.preventDefault();
        if (!validateRealtimeDates()) {
            return;
        }

        const select = document.getElementById('product-variant');
        const product = select.value;
        const code = document.getElementById('batch-code').value;
        const prodDateStr = document.getElementById('prod-date').value;
        const expDateStr = document.getElementById('exp-date').value;
        const qtyInput = document.getElementById('prod-qty');
        const qty = Math.max(0, parseInt(qtyInput.value, 10) || 0);

        // Validasi: Jumlah produksi harus > 0 dan kode batch demo hanya bisa disimpan 1 kali
        if (qty <= 0 || demoBatchSaved || batches.some(b => b.code === code)) {
            openBatchCannotSaveModal();
            return;
        }

        const now = new Date();
        const refDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const prodDateObj = parseSlashDate(prodDateStr) || refDate;
        const expDateObj = parseSlashDate(expDateStr) || addDaysToDate(refDate, 16);
        const diffDays = Math.max(0, Math.round((expDateObj - refDate) / (1000 * 60 * 60 * 24)));

        demoBatchSaved = true;

        batches.push({
            product,
            code,
            prodDateDisplay: formatShortDate(prodDateObj),
            expDateDisplay: formatShortDate(expDateObj),
            expDayMonth: formatDayMonth(expDateObj),
            daysLeft: diffDays,
            stock: qty
        });
        saveStoredBatches(batches);

        const expIso = `${expDateObj.getFullYear()}-${String(expDateObj.getMonth() + 1).padStart(2, '0')}-${String(expDateObj.getDate()).padStart(2, '0')}`;
        fetch('{{ route("admin.products.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nama_barang: `Jamu ${product} 250ml`,
                ukuran: '250 ml',
                harga: 15000,
                stok: qty,
                kode_batch: code,
                tgl_kedaluwarsa: expIso
            })
        }).catch(() => {});

        renderBatches();
        openBatchSavedModal(qty, code);
    }

    function resetDemoData() {
        const today = new Date();
        batches = [];
        localStorage.removeItem('typ_herbal_admin_batches');
        localStorage.removeItem('typ_herbal_orders');
        localStorage.removeItem('typ_herbal_admin_products');
        localStorage.removeItem('typ_herbal_cart');
        demoBatchSaved = false;
        document.getElementById('product-variant').selectedIndex = 0;
        document.getElementById('prod-date').value = formatSlashDate(today);
        document.getElementById('exp-date').value = formatSlashDate(addDaysToDate(today, 16));
        document.getElementById('prod-qty').value = '0';
        closeFefoOrderModal();
        closeFillBatchProductionModal();
        closeBatchSavedModal();
        closeBatchCannotSaveModal();
        closeAttentionBatchModal();
        validateRealtimeDates();
        filterBatches('all');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date();
        document.getElementById('prod-date').value = formatSlashDate(today);
        document.getElementById('exp-date').value = formatSlashDate(addDaysToDate(today, 16));
        updateBatchCodePreview();
        renderBatches();

        if (window.location.search.includes('open_attention=1')) {
            openAttentionBatchModal();
        }
    });
</script>
@endpush
