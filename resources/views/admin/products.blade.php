@extends('layouts.admin')

@section('title', 'Produk & Data AI — TYP-Care Backoffice')
@section('breadcrumb', 'Produk & data AI')
@section('hide_footer', 'true')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-[25px] sm:text-[27px] font-bold text-[#18221b] tracking-tight leading-tight">Produk &amp; data AI</h2>
            <p class="text-[13.5px] text-[#6e736b] mt-1">Kelola varian jamu dan informasi yang menjadi acuan rekomendasi AI.</p>
        </div>
        <div>
            <button
                type="button"
                onclick="openAddProductModal()"
                class="bg-[#d86b43] hover:bg-[#c35b35] text-white font-semibold text-[13px] px-5 py-2.5 rounded-lg inline-flex items-center justify-center shadow-2xs transition cursor-pointer"
            >
                Tambah produk
            </button>
        </div>
    </div>

    <!-- Top 3-Column Summary Card -->
    <div class="mt-5 bg-white rounded-xl border border-[#e6e2d8] px-6 py-4 shadow-[0_1px_2px_rgba(0,0,0,0.02)] grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Col 1: Katalog Produk -->
        <div>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.06em] text-[#7a7f76]">KATALOG PRODUK</p>
            <p class="text-[19px] font-bold text-[#18221b] mt-1 leading-snug">
                <span id="summary-variant-count">0</span> varian dengan stok
            </p>
        </div>

        <!-- Col 2: Stok Layak Jual -->
        <div>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.06em] text-[#7a7f76]">STOK LAYAK JUAL</p>
            <p class="mt-1 leading-snug flex items-baseline gap-2.5">
                <span id="summary-bottle-count" class="text-[20px] font-bold text-[#18221b]">0</span>
                <span class="text-xs font-normal text-[#7a7f76]">botol</span>
            </p>
        </div>

        <!-- Col 3: Pengetahuan AI -->
        <div>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.06em] text-[#7a7f76]">PENGETAHUAN AI</p>
            <p class="text-[14px] font-bold text-[#1f6b3b] mt-1.5 leading-snug">
                Tersinkronisasi dengan AI Chatbot
            </p>
        </div>
    </div>

    <!-- Main Table Card: Daftar Varian Jamu -->
    <div class="mt-5 bg-white rounded-xl border border-[#e6e2d8] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div>
            <h3 class="text-[16px] font-bold text-[#18221b]">Daftar varian jamu</h3>
            <p class="text-xs text-[#7a7f76] mt-0.5">Stok tidak termasuk batch terkunci H-3.</p>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ece8df] text-[11px] font-medium text-[#7a7f76]">
                        <th class="py-3 pr-4">Produk &amp; ukuran</th>
                        <th class="py-3 px-4">Harga</th>
                        <th class="py-3 px-4">Stok layak jual</th>
                        <th class="py-3 px-4">Komposisi utama</th>
                        <th class="py-3 px-4">Alergen / pantangan</th>
                        <th class="py-3 pl-4 text-left w-[150px]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ai-products-tbody" class="divide-y divide-[#ece8df] text-xs">
                    <!-- Rendered dynamically by JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Green Info Callout Banner -->
    <div class="mt-5 bg-[#e6efe8] border border-[#d3e2d7] rounded-xl p-5 sm:px-6 sm:py-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="max-w-3xl">
            <h3 class="text-[15px] font-bold text-[#1b4d2e] leading-snug">
                Data produk yang lengkap, rekomendasi yang lebih aman.
            </h3>
            <p class="text-xs text-[#4a6453] mt-1.5 leading-relaxed">
                AI membaca komposisi, manfaat, dan pantangan terbaru. Produk tanpa stok layak jual tidak direkomendasikan.
            </p>
            <p class="text-xs text-[#4a6453] mt-2 leading-relaxed">
                Periksa alergi dan kondisi pantangan setiap kali memperbarui produk.
            </p>
            <p class="text-[11px] text-[#637b6b] mt-2">
                Klik Edit untuk mencoba perubahan harga, komposisi, manfaat, dan pantangan.
            </p>
        </div>

        <button
            type="button"
            onclick="openAiGuideModal()"
            class="bg-[#f4f7f4] hover:bg-white text-[#1e4930] border border-[#d5e2d8] font-semibold text-xs px-4 py-2.5 rounded-lg self-start sm:self-end shrink-0 transition cursor-pointer shadow-2xs"
        >
            Panduan data AI
        </button>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 1: Edit / Tambah Produk Jamu                                  -->
    <!-- (media_1795781712090_05d9c679.png & media_1795781712034_9fe0e7e0)    -->
    <!-- =================================================================== -->
    <div id="product-ai-modal" onclick="if(event.target === this) closeProductModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[660px] p-7 sm:p-8 shadow-2xl my-auto">
            <!-- Header Row -->
            <div class="flex items-start justify-between gap-4">
                <h3 id="modal-form-title" class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Edit Kunyit Asam
                </h3>
                <button
                    type="button"
                    onclick="closeProductModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Detail produk dan pengetahuan AI disimpan bersama.
            </p>
            <p class="text-[12.5px] font-bold text-[#9a5018] mt-1.5">
                PROTOTIPE · Gunakan tombol contoh untuk mencoba pembaruan.
            </p>

            <form id="product-ai-form" onsubmit="saveProductRow(event)" class="mt-5 space-y-4">
                <input type="hidden" id="edit-row-index" value="-1">

                <!-- Varian Produk -->
                <div>
                    <label for="input-variant-display" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Varian produk</label>
                    <input
                        type="text"
                        id="input-variant-display"
                        required
                        class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-3.5 text-[15.5px] text-[#1c241e] focus:outline-none transition"
                    >
                </div>

                <!-- Harga Satuan & Ukuran Botol -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="input-price-display" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Harga satuan</label>
                        <input
                            type="text"
                            id="input-price-display"
                            required
                            class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-3.5 text-[15.5px] text-[#1c241e] focus:outline-none transition"
                        >
                    </div>
                    <div>
                        <label for="input-bottle-size" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Ukuran botol</label>
                        <input
                            type="text"
                            id="input-bottle-size"
                            required
                            class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-3.5 text-[15.5px] text-[#1c241e] focus:outline-none transition"
                        >
                    </div>
                </div>

                <!-- Section Header: PENGETAHUAN AI CHATBOT -->
                <div class="pt-2">
                    <p class="text-[12px] font-bold uppercase tracking-[0.04em] text-[#1e5631]">PENGETAHUAN AI CHATBOT</p>
                </div>

                <!-- Komposisi Bahan Alami -->
                <div>
                    <label for="input-composition" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Komposisi bahan alami</label>
                    <input
                        type="text"
                        id="input-composition"
                        required
                        class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-4 text-[15px] text-[#1c241e] focus:outline-none transition"
                    >
                </div>

                <!-- Manfaat Kesehatan Utama -->
                <div>
                    <label for="input-benefit" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Manfaat kesehatan utama</label>
                    <input
                        type="text"
                        id="input-benefit"
                        required
                        class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-4 text-[15px] text-[#1c241e] focus:outline-none transition"
                    >
                </div>

                <!-- Alergen / Kondisi Pantangan -->
                <div>
                    <label for="input-allergen" class="block text-[13.5px] font-medium text-[#5e645d] mb-1.5">Alergen / kondisi pantangan</label>
                    <input
                        type="text"
                        id="input-allergen"
                        required
                        class="w-full bg-[#f3f5f3] border border-transparent focus:border-[#1f5633] focus:bg-white rounded-xl px-4 py-4 text-[15px] text-[#1c241e] focus:outline-none transition"
                    >
                </div>

                <!-- Note Before Buttons -->
                <p class="text-[13.5px] text-[#687069] pt-2">
                    Perubahan menjadi acuan AI setelah Anda menekan Simpan.
                </p>

                <!-- 3-Button Row -->
                <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <button
                        type="button"
                        onclick="applySampleProductUpdate()"
                        class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer sm:w-[245px] shrink-0"
                    >
                        Gunakan contoh pembaruan
                    </button>

                    <button
                        type="button"
                        onclick="closeProductModal()"
                        class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer sm:w-[115px] shrink-0"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="modal-submit-btn"
                        class="bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer flex-1"
                    >
                        Simpan perubahan
                    </button>
                </div>

                <p class="text-[12px] text-[#888e88] pt-1">
                    Pilihan data contoh · bukan input teks bebas
                </p>
            </form>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 2: Produk berhasil disimpan (media_1795781712091_c441c3a8)     -->
    <!-- =================================================================== -->
    <div id="product-saved-modal" onclick="if(event.target === this) closeProductSavedModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Produk berhasil disimpan
                </h3>
                <button
                    type="button"
                    onclick="closeProductSavedModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Perubahan produk dan pengetahuan AI sudah tersinkronisasi di prototipe.
            </p>

            <button
                type="button"
                onclick="closeProductSavedModal()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Kembali ke produk
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 3: Produk belum dapat dihapus (media_1795781712093_898f9aac)   -->
    <!-- (Untuk produk yang masih memiliki batch stok & riwayat transaksi)   -->
    <!-- =================================================================== -->
    <div id="cannot-delete-product-modal" onclick="if(event.target === this) closeCannotDeleteProductModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Produk belum dapat dihapus
                </h3>
                <button
                    type="button"
                    onclick="closeCannotDeleteProductModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Produk ini masih memiliki batch stok dan riwayat transaksi. Selesaikan pengelolaan batch terlebih dahulu agar penelusuran pesanan tetap terjaga.
            </p>

            <button
                type="button"
                onclick="closeCannotDeleteProductModal()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Mengerti
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 4: Hapus produk Temulawak? (media_1795781712057_35490011.png) -->
    <!-- (Untuk produk demo tambahan yang belum memiliki stok / transaksi)   -->
    <!-- =================================================================== -->
    <div id="delete-product-modal" onclick="if(event.target === this) closeDeleteProductModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 id="delete-product-heading" class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Hapus produk Temulawak?
                </h3>
                <button
                    type="button"
                    onclick="closeDeleteProductModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Produk demo ini belum memiliki stok atau transaksi. Produk akan dihapus dari katalog dan acuan AI.
            </p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <button
                    type="button"
                    onclick="closeDeleteProductModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="button"
                    onclick="confirmDeleteProductRow()"
                    class="bg-[#fdf0f0] hover:bg-[#fae2e2] text-[#b42323] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Ya, hapus produk
                </button>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 5: Panduan data AI (media_1795781712087_14e700e4.png)          -->
    <!-- =================================================================== -->
    <div id="ai-guide-modal" onclick="if(event.target === this) closeAiGuideModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[600px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Panduan data AI
                </h3>
                <button
                    type="button"
                    onclick="closeAiGuideModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Perbarui data produk dengan informasi yang jelas dan relevan.
            </p>

            <div class="mt-6 space-y-5">
                <div>
                    <h4 class="text-[18px] font-bold text-[#143d23]">01 &nbsp;Komposisi bahan alami</h4>
                    <p class="text-[15px] text-[#5e645d] mt-1.5">
                        Cantumkan bahan utama dan pemanis yang digunakan.
                    </p>
                </div>

                <div>
                    <h4 class="text-[18px] font-bold text-[#143d23]">02 &nbsp;Manfaat kesehatan</h4>
                    <p class="text-[15px] text-[#5e645d] mt-1.5">
                        Hindari klaim pengobatan. Tuliskan manfaat secara wajar.
                    </p>
                </div>

                <div>
                    <h4 class="text-[18px] font-bold text-[#143d23]">03 &nbsp;Alergen &amp; kondisi pantangan</h4>
                    <p class="text-[15px] text-[#5e645d] mt-1.5">
                        Misalnya: madu, sensitif jahe, maag atau asam lambung tinggi.
                    </p>
                </div>
            </div>

            <p class="mt-6 text-[14px] font-medium text-[#1e5631]">
                AI hanya merekomendasikan produk dengan stok layak jual &gt; 0.
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const CATALOG_AI_PRODUCTS = [
        {
            name: 'Kunyit Asam Royal',
            bottleSize: '250 ml',
            sizeSubtext: '250 ml · Jamu botolan',
            price: 15000,
            stock: 0,
            hasHistory: false,
            composition: 'Rimpang kunyit segar, asam jawa murni, gula aren, kayu manis',
            benefit: 'Daily Detox & Antioksidan, membantu pencernaan dan meredakan nyeri haid',
            allergen: 'Maag akut / asam lambung tinggi'
        },
        {
            name: 'Beras Kencur Creamy',
            bottleSize: '250 ml',
            sizeSubtext: '250 ml · Jamu botolan',
            price: 16000,
            stock: 0,
            hasHistory: false,
            composition: 'Sari beras putih sangrai, rimpang kencur segar, gula aren, jahe, kayu secang',
            benefit: 'Stamina & Pegal Linu, memulihkan tenaga dan menjaga nafsu makan',
            allergen: 'Perhatikan asupan gula harian'
        },
        {
            name: 'Temulawak Honey',
            bottleSize: '500 ml',
            sizeSubtext: '500 ml · Jamu botolan',
            price: 25000,
            stock: 0,
            hasHistory: false,
            composition: 'Rimpang temulawak segar, madu murni, gula aren, asam jawa, serai wangi',
            benefit: 'Imunitas & Pencernaan, memelihara fungsi hati dan daya tahan tubuh',
            allergen: 'Gangguan empedu / alergi madu'
        },
        {
            name: 'Kunyit Asam Sirih',
            bottleSize: '250 ml',
            sizeSubtext: '250 ml · Jamu botolan',
            price: 18000,
            stock: 0,
            hasHistory: false,
            composition: 'Rimpang kunyit segar, daun sirih hijau segar, asam jawa murni, gula aren',
            benefit: 'Hangat Tubuh & Metabolisme, menjaga kesegaran tubuh dari dalam',
            allergen: 'Lambung sensitif (konsumsi setelah makan)'
        },
        {
            name: 'Jeruk Nipis Gula Batu',
            bottleSize: '250 ml',
            sizeSubtext: '250 ml · Jamu botolan',
            price: 15000,
            stock: 0,
            hasHistory: false,
            composition: 'Air mineral murni, perasan jeruk nipis segar, gula batu kristal, garam mineral',
            benefit: 'Kesegaran Tenggorokan & Vitamin C alami harian',
            allergen: 'Asam sitrus / hindari saat perut kosong'
        },
        {
            name: 'Kunyit Asam Sirih Pinang Manjakani',
            bottleSize: '250 ml',
            sizeSubtext: '250 ml · Jamu botolan',
            price: 20000,
            stock: 0,
            hasHistory: false,
            composition: 'Rimpang kunyit, asam jawa, daun sirih hijau, pinang muda, manjakani, gula aren',
            benefit: 'Perawatan Alami & Vitalitas, menjaga kebugaran dan kenyamanan bulanan',
            allergen: 'Tidak disarankan untuk ibu hamil'
        }
    ];

    function loadStoredAdminProducts() {
        try {
            const raw = localStorage.getItem('typ_herbal_admin_products');
            if (!raw) {
                return JSON.parse(JSON.stringify(CATALOG_AI_PRODUCTS));
            }
            const parsed = JSON.parse(raw);
            if (!Array.isArray(parsed) || parsed.length === 0) {
                return JSON.parse(JSON.stringify(CATALOG_AI_PRODUCTS));
            }
            return parsed;
        } catch (e) {
            return JSON.parse(JSON.stringify(CATALOG_AI_PRODUCTS));
        }
    }

    function saveStoredAdminProducts(list) {
        localStorage.setItem('typ_herbal_admin_products', JSON.stringify(list));
    }

    function getSellableBatchStockForProduct(productName) {
        try {
            const storedBatches = JSON.parse(localStorage.getItem('typ_herbal_admin_batches') || '[]');
            const target = String(productName || '').toLowerCase();
            return storedBatches
                .filter(b => Number(b.daysLeft) > 3 && String(b.product || '').toLowerCase() === target)
                .reduce((sum, b) => sum + Number(b.stock || 0), 0);
        } catch (e) {
            return 0;
        }
    }

    let aiProducts = loadStoredAdminProducts();
    let pendingDeleteIndex = -1;

    function toggleMobileSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function formatRupiah(num) {
        const clean = Number(String(num).replace(/[^0-9]/g, '')) || 0;
        return 'Rp ' + clean.toLocaleString('id-ID');
    }

    function parseRupiah(str) {
        return Number(String(str).replace(/[^0-9]/g, '')) || 15000;
    }

    function renderAiProducts() {
        const tbody = document.getElementById('ai-products-tbody');
        let totalBottles = 0;
        let activeVariants = 0;

        const rows = aiProducts.map((item, idx) => {
            const batchStock = getSellableBatchStockForProduct(item.name);
            const stock = (Number(item.stock) || 0) + batchStock;
            totalBottles += stock;
            if (stock > 0) activeVariants++;

            return `
                <tr class="hover:bg-[#faf9f5]/60 transition">
                    <td class="py-4 pr-4">
                        <div class="font-bold text-[14px] text-[#18221b]">${item.name}</div>
                        <div class="text-[11.5px] text-[#8c9188] mt-0.5">${item.sizeSubtext || (item.bottleSize + ' · Jamu botolan')}</div>
                    </td>
                    <td class="py-4 px-4 font-semibold text-[#18221b]">${formatRupiah(item.price)}</td>
                    <td class="py-4 px-4 font-bold text-[14px] text-[#1e6f3d]">${stock}</td>
                    <td class="py-4 px-4 text-[#4a4f47]">${item.composition}</td>
                    <td class="py-4 px-4 font-medium text-[#b45309]">${item.allergen}</td>
                    <td class="py-4 pl-4 whitespace-nowrap">
                        <button type="button" onclick="editProductRow(${idx})" class="bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-3.5 py-2 rounded-lg transition cursor-pointer">
                            Edit
                        </button>
                        <button type="button" onclick="deleteProductRow(${idx})" class="bg-[#fdf0f0] hover:bg-[#fbdada] text-[#c53030] font-semibold text-xs px-3.5 py-2 rounded-lg transition cursor-pointer ml-1.5">
                            Hapus
                        </button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = rows.length
            ? rows.join('')
            : `<tr><td colspan="6" class="py-8 text-center text-xs text-[#8c9188]">Belum ada data produk masuk. Klik Tambah produk untuk menambahkan varian jamu.</td></tr>`;

        document.getElementById('summary-variant-count').textContent = activeVariants;
        document.getElementById('summary-bottle-count').textContent = totalBottles;
    }

    function editProductRow(index) {
        const item = aiProducts[index];
        if (!item) return;

        const bottleSize = item.bottleSize || '250 ml';
        document.getElementById('modal-form-title').textContent = `Edit ${item.name}`;
        document.getElementById('modal-submit-btn').textContent = 'Simpan perubahan';
        document.getElementById('edit-row-index').value = String(index);
        document.getElementById('input-variant-display').value = `${item.name} · ${bottleSize}`;
        document.getElementById('input-price-display').value = formatRupiah(item.price);
        document.getElementById('input-bottle-size').value = bottleSize;
        document.getElementById('input-composition').value = item.composition;
        document.getElementById('input-benefit').value = item.benefit || 'Membantu menjaga nafsu makan';
        document.getElementById('input-allergen').value = item.allergen;

        const modal = document.getElementById('product-ai-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Modal "Tambah produk jamu" (media_1795781712090_05d9c679.png)
    function openAddProductModal() {
        document.getElementById('modal-form-title').textContent = 'Tambah produk jamu';
        document.getElementById('modal-submit-btn').textContent = 'Tambah Temulawak';
        document.getElementById('edit-row-index').value = '-1';
        document.getElementById('input-variant-display').value = 'Temulawak · 250 ml';
        document.getElementById('input-price-display').value = 'Rp 15.000';
        document.getElementById('input-bottle-size').value = '250 ml';
        document.getElementById('input-composition').value = 'Temulawak segar, gula aren, air';
        document.getElementById('input-benefit').value = 'Membantu menjaga nafsu makan';
        document.getElementById('input-allergen').value = 'Gangguan empedu';

        const modal = document.getElementById('product-ai-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function applySampleProductUpdate() {
        const index = parseInt(document.getElementById('edit-row-index').value, 10);
        if (index >= 0 && aiProducts[index]) {
            const item = aiProducts[index];
            const sample = item.sampleUpdate || {
                price: 16500,
                bottleSize: '250 ml',
                composition: 'Temulawak segar, kurma, madu hutan, gula aren',
                benefit: 'Membantu menjaga nafsu makan dan fungsi hati',
                allergen: 'Gangguan empedu'
            };

            const currentPrice = parseRupiah(document.getElementById('input-price-display').value);
            const isAlreadySample = currentPrice === sample.price;

            if (isAlreadySample) {
                const orig = {
                    name: item.name,
                    bottleSize: item.bottleSize || '250 ml',
                    price: 15000,
                    composition: 'Temulawak segar, gula aren, air',
                    benefit: 'Membantu menjaga nafsu makan',
                    allergen: 'Gangguan empedu'
                };
                document.getElementById('input-variant-display').value = `${orig.name} · ${orig.bottleSize}`;
                document.getElementById('input-price-display').value = formatRupiah(orig.price);
                document.getElementById('input-bottle-size').value = orig.bottleSize;
                document.getElementById('input-composition').value = orig.composition;
                document.getElementById('input-benefit').value = orig.benefit;
                document.getElementById('input-allergen').value = orig.allergen;
            } else {
                document.getElementById('input-variant-display').value = `${item.name} · ${sample.bottleSize}`;
                document.getElementById('input-price-display').value = formatRupiah(sample.price);
                document.getElementById('input-bottle-size').value = sample.bottleSize;
                document.getElementById('input-composition').value = sample.composition;
                document.getElementById('input-benefit').value = sample.benefit;
                document.getElementById('input-allergen').value = sample.allergen;
            }
        } else {
            // Mode Tambah produk jamu
            const currentComp = document.getElementById('input-composition').value;
            if (currentComp === 'Temulawak segar, gula aren, air') {
                document.getElementById('input-price-display').value = 'Rp 16.000';
                document.getElementById('input-composition').value = 'Temulawak segar, kurma, gula aren, air';
                document.getElementById('input-benefit').value = 'Membantu menjaga nafsu makan dan kebugaran hati';
            } else {
                document.getElementById('input-price-display').value = 'Rp 15.000';
                document.getElementById('input-composition').value = 'Temulawak segar, gula aren, air';
                document.getElementById('input-benefit').value = 'Membantu menjaga nafsu makan';
            }
        }
    }

    function closeProductModal() {
        const modal = document.getElementById('product-ai-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openProductSavedModal() {
        const modal = document.getElementById('product-saved-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProductSavedModal() {
        const modal = document.getElementById('product-saved-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function saveProductRow(event) {
        event.preventDefault();
        const index = parseInt(document.getElementById('edit-row-index').value, 10);
        const variantRaw = document.getElementById('input-variant-display').value.trim();
        const namePart = variantRaw.split('·')[0].trim() || 'Temulawak';
        const bottleSize = document.getElementById('input-bottle-size').value.trim() || '250 ml';
        const priceNum = parseRupiah(document.getElementById('input-price-display').value);
        const composition = document.getElementById('input-composition').value.trim();
        const benefit = document.getElementById('input-benefit').value.trim();
        const allergen = document.getElementById('input-allergen').value.trim();

        if (index >= 0 && index < aiProducts.length) {
            aiProducts[index] = {
                ...aiProducts[index],
                name: namePart,
                bottleSize: bottleSize,
                sizeSubtext: `${bottleSize} · Jamu botolan`,
                price: priceNum,
                composition: composition,
                benefit: benefit,
                allergen: allergen
            };
        } else {
            aiProducts.push({
                name: namePart,
                bottleSize: bottleSize,
                sizeSubtext: `${bottleSize} · Jamu botolan`,
                price: priceNum,
                stock: 0,
                hasHistory: false,
                composition: composition,
                benefit: benefit,
                allergen: allergen
            });
        }

        fetch('{{ route("admin.products.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nama_barang: `Jamu ${namePart} ${bottleSize.replace(/\s+/g, '')}`,
                ukuran: bottleSize,
                harga: priceNum,
                stok: index >= 0 && aiProducts[index] ? aiProducts[index].stock : 0,
                komposisi: composition,
                manfaat_kesehatan: benefit,
                kandungan_alergen: allergen
            })
        }).catch(() => {});

        saveStoredAdminProducts(aiProducts);
        closeProductModal();
        renderAiProducts();
        openProductSavedModal();
    }

    function deleteProductRow(index) {
        const item = aiProducts[index];
        if (!item) return;

        const totalStock = (Number(item.stock) || 0) + getSellableBatchStockForProduct(item.name);

        // Jika produk masih memiliki batch stok atau riwayat transaksi -> tampilkan "Produk belum dapat dihapus"
        if (item.hasHistory || totalStock > 0) {
            const cannotModal = document.getElementById('cannot-delete-product-modal');
            cannotModal.classList.remove('hidden');
            cannotModal.classList.add('flex');
            return;
        }

        // Jika produk belum memiliki stok/transaksi -> tampilkan "Hapus produk <Nama>?"
        pendingDeleteIndex = index;
        document.getElementById('delete-product-heading').textContent = `Hapus produk ${item.name}?`;

        const modal = document.getElementById('delete-product-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCannotDeleteProductModal() {
        const modal = document.getElementById('cannot-delete-product-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function closeDeleteProductModal() {
        pendingDeleteIndex = -1;
        const modal = document.getElementById('delete-product-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmDeleteProductRow() {
        if (pendingDeleteIndex >= 0 && pendingDeleteIndex < aiProducts.length) {
            aiProducts.splice(pendingDeleteIndex, 1);
            saveStoredAdminProducts(aiProducts);
            renderAiProducts();
        }
        closeDeleteProductModal();
    }

    function openAiGuideModal() {
        const modal = document.getElementById('ai-guide-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAiGuideModal() {
        const modal = document.getElementById('ai-guide-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function resetDemoData() {
        aiProducts = JSON.parse(JSON.stringify(CATALOG_AI_PRODUCTS));
        localStorage.removeItem('typ_herbal_admin_products');
        localStorage.removeItem('typ_herbal_orders');
        localStorage.removeItem('typ_herbal_admin_batches');
        localStorage.removeItem('typ_herbal_cart');
        closeProductModal();
        closeProductSavedModal();
        closeCannotDeleteProductModal();
        closeDeleteProductModal();
        closeAiGuideModal();
        renderAiProducts();
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderAiProducts();
    });
</script>
@endpush
