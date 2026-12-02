@extends('layouts.admin')

@section('title', 'Laporan Penjualan — TYP-Care Backoffice')
@section('breadcrumb', 'Laporan penjualan')
@section('hide_footer', 'true')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-[25px] sm:text-[27px] font-bold text-[#18221b] tracking-tight leading-tight">Laporan penjualan</h2>
            <p class="text-[13.5px] text-[#6e736b] mt-1">Rekap transaksi lunas dan selesai, lengkap dengan penelusuran batch.</p>
        </div>

        <div>
            <button
                type="button"
                onclick="openPdfPreviewModal()"
                class="bg-[#d86b43] hover:bg-[#c35b35] text-white font-semibold text-[13px] px-6 py-2.5 rounded-lg inline-flex items-center justify-center shadow-2xs transition cursor-pointer"
            >
                Pratinjau laporan PDF
            </button>
        </div>
    </div>

    <!-- Periode Penjualan Filter Card -->
    <div class="mt-5 bg-white rounded-xl border border-[#e6e2d8] p-4 sm:px-5 sm:py-4 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <p class="text-[10.5px] font-semibold uppercase tracking-[0.06em] text-[#7a7f76]">PERIODE PENJUALAN</p>

        <div class="mt-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-4 flex-wrap">
                <button
                    type="button"
                    onclick="openPeriodSelectModal()"
                    class="bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-5 py-2.5 rounded-lg transition cursor-pointer"
                >
                    Pilih periode laporan
                </button>
                <span id="report-period-label" class="text-[13.5px] font-bold text-[#18221b]">01 &ndash; 12 November 2026</span>
            </div>

            <button
                type="button"
                onclick="applyPeriodFilter(true)"
                class="bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-5 py-2.5 rounded-lg transition cursor-pointer self-start sm:self-center"
            >
                Terapkan filter
            </button>
        </div>
    </div>

    <!-- 3 KPI Summary Cards -->
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1: Transaksi lunas / selesai -->
        <div class="bg-white rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
            <span class="text-xs font-medium text-[#6e736b]">Transaksi lunas / selesai</span>
            <p id="report-kpi-tx" class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug">0</p>
        </div>

        <!-- Card 2: Botol terjual (lunas) -->
        <div class="bg-white rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
            <span class="text-xs font-medium text-[#6e736b]">Botol terjual (lunas)</span>
            <p id="report-kpi-bottles" class="text-[25px] font-bold text-[#18221b] tracking-tight mt-1.5 leading-snug">0</p>
        </div>

        <!-- Card 3: Pendapatan penjualan -->
        <div class="bg-white rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
            <span class="text-xs font-medium text-[#6e736b]">Pendapatan penjualan</span>
            <p id="report-kpi-revenue" class="text-[25px] font-bold text-[#1f5633] tracking-tight mt-1.5 leading-snug">Rp 0</p>
        </div>
    </div>

    <!-- Main Sales Report Table Card -->
    <div class="mt-4 bg-white rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ebf3ed] text-[11.5px] font-medium text-[#526658]">
                        <th class="py-3 pl-4 pr-4 rounded-l-lg">ID pesanan</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Pelanggan / produk &amp; batch FEFO</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 pl-4 pr-4 rounded-r-lg">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="reports-tbody" class="divide-y divide-[#ece8df] text-xs">
                    <!-- Rendered dynamically by JS -->
                </tbody>
            </table>
        </div>

        <!-- Table Card Bottom Footnote -->
        <div class="pt-4 mt-2 border-t border-[#ece8df] text-[11.5px] text-[#7a7f76]">
            Transaksi dibatalkan tidak dihitung. Nilai penjualan lunas bukan laba setelah biaya operasional.
        </div>
    </div>

    <!-- Bottom Page Credit -->
    <p class="mt-5 px-1 text-xs text-[#7a7f76]">
        TYP HERBAL DRINK · Disiapkan oleh Rinaldi Mulya Putra
    </p>

    <!-- =================================================================== -->
    <!-- MODAL 1: Pilih periode laporan (media_1795781712089_1e960171.png)   -->
    <!-- =================================================================== -->
    <div id="period-select-modal" onclick="if(event.target === this) closePeriodSelectModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Pilih periode laporan
                </h3>
                <button
                    type="button"
                    onclick="closePeriodSelectModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Pilih rentang tanggal periode laporan atau gunakan rekap harian. Hasil memperhitungkan pembatalan pesanan.
            </p>

            <!-- Option 1: Periode (Bisa Pilih Tanggal Mulai & Tanggal Akhir) -->
            <div class="mt-5 bg-[#f4f7f4] border border-[#dce6de] rounded-2xl p-4">
                <div class="flex items-center justify-between gap-2">
                    <span id="period-btn-0" class="text-[15.5px] font-bold text-[#1d4d2e]">
                        Periode Bulan Berjalan
                    </span>
                </div>

                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="period-start-date" class="block text-[11.5px] font-semibold text-[#526658] mb-1">
                            Tanggal mulai
                        </label>
                        <input
                            type="date"
                            id="period-start-date"
                            onchange="updateCustomPeriodPreview()"
                            class="w-full bg-white border border-[#d4e0d7] focus:border-[#1e5631] rounded-xl px-3 py-2 text-xs font-semibold text-[#18221b] focus:outline-none transition cursor-pointer"
                        >
                    </div>
                    <div>
                        <label for="period-end-date" class="block text-[11.5px] font-semibold text-[#526658] mb-1">
                            Tanggal akhir
                        </label>
                        <input
                            type="date"
                            id="period-end-date"
                            onchange="updateCustomPeriodPreview()"
                            class="w-full bg-white border border-[#d4e0d7] focus:border-[#1e5631] rounded-xl px-3 py-2 text-xs font-semibold text-[#18221b] focus:outline-none transition cursor-pointer"
                        >
                    </div>
                </div>

                <p id="period-date-error" class="hidden mt-2 text-[11.5px] font-semibold text-[#b42323]">
                    Tanggal akhir tidak boleh lebih awal dari tanggal mulai.
                </p>

                <div class="mt-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <p id="period-meta-0" class="text-[13.5px] text-[#5e645d]">
                        0 transaksi · Rp 0
                    </p>
                    <button
                        type="button"
                        onclick="chooseCustomPeriodFromModal()"
                        class="bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                    >
                        Gunakan periode ini
                    </button>
                </div>
            </div>

            <!-- Option 2: Harian hari ini (Dibiarkan tetap sama) -->
            <div class="mt-4">
                <button
                    type="button"
                    id="period-btn-1"
                    onclick="choosePeriodFromModal(1)"
                    class="w-full bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[15.5px] px-5 py-4 rounded-xl text-left transition cursor-pointer"
                >
                    Harian Hari Ini
                </button>
                <p id="period-meta-1" class="text-[14.5px] text-[#5e645d] mt-2 pl-2">
                    0 transaksi · Rp 0
                </p>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 2: Filter laporan diterapkan (media_1795781712064_c16cda24)   -->
    <!-- =================================================================== -->
    <div id="filter-applied-modal" onclick="if(event.target === this) closeFilterAppliedModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Filter laporan diterapkan
                </h3>
                <button
                    type="button"
                    onclick="closeFilterAppliedModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Rekap mengikuti periode yang dipilih. Transaksi dibatalkan tidak masuk dalam ringkasan penjualan.
            </p>

            <button
                type="button"
                onclick="closeFilterAppliedModal()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Lihat hasil laporan
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 3: Pratinjau laporan (media_1795781712094_007f29e2.png)       -->
    <!-- =================================================================== -->
    <div id="pdf-preview-modal" onclick="if(event.target === this) closePdfPreviewModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-[#edf2ee] rounded-3xl border border-[#dce5de] w-full max-w-[900px] p-5 sm:p-8 shadow-2xl my-auto">
            <!-- Top Bar: Pratinjau laporan + Ekspor / cetak PDF + Tutup -->
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <h3 class="text-[24px] sm:text-[26px] font-bold text-[#143d23] tracking-tight">
                    Pratinjau laporan
                </h3>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="pdf-export-action-btn"
                        onclick="handleExportReportPdf()"
                        class="bg-[#e4ece6] hover:bg-[#d6e2d9] text-[#1d4d2e] font-bold text-[13.5px] px-5 py-2.5 rounded-xl transition cursor-pointer"
                    >
                        Ekspor / cetak PDF
                    </button>
                    <button
                        type="button"
                        onclick="closePdfPreviewModal()"
                        class="bg-[#e4ece6] hover:bg-[#d6e2d9] text-[#1d4d2e] font-bold text-[13.5px] px-5 py-2.5 rounded-xl transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>

            <!-- White A4 Document Frame -->
            <div class="mt-6 bg-white mx-auto max-w-[680px] p-7 sm:p-10 shadow-xs">
                <!-- Document Header -->
                <div>
                    <h4 class="text-[22px] sm:text-[24px] font-bold text-[#143d23] tracking-tight">UMKM TYP HERBAL DRINK</h4>
                    <p class="text-[13.5px] text-[#687069] mt-1">TYP-Care · Laporan penjualan</p>
                </div>

                <!-- Green Divider -->
                <div class="h-[2px] bg-[#143d23] my-5"></div>

                <!-- Period & Printed Metadata Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-[#687069]">PERIODE</p>
                        <p id="pdf-doc-period" class="text-[15px] font-bold text-[#18221b] mt-1">01 &ndash; 12 November 2026</p>
                    </div>
                    <div class="sm: pl-10 text-[12px] text-[#687069] space-y-1">
                        <p id="pdf-doc-print-date">Dicetak: 12 November 2026</p>
                        <p>Pengelola: Rinaldi Mulya Putra</p>
                    </div>
                </div>

                <!-- 3 KPI Boxes inside Document -->
                <div class="mt-6 grid grid-cols-3 gap-3">
                    <div class="bg-[#f2f5f2] rounded-xl p-3.5 sm:p-4">
                        <p class="text-[11.5px] text-[#687069]">Transaksi lunas</p>
                        <p id="pdf-tx-count" class="text-[20px] sm:text-[22px] font-bold text-[#143d23] mt-1.5">4</p>
                    </div>
                    <div class="bg-[#f2f5f2] rounded-xl p-3.5 sm:p-4">
                        <p class="text-[11.5px] text-[#687069]">Botol terjual</p>
                        <p id="pdf-bottle-count" class="text-[20px] sm:text-[22px] font-bold text-[#143d23] mt-1.5">33</p>
                    </div>
                    <div class="bg-[#f2f5f2] rounded-xl p-3.5 sm:p-4">
                        <p class="text-[11.5px] text-[#687069]">Pendapatan penjualan</p>
                        <p id="pdf-revenue-total" class="text-[18px] sm:text-[20px] font-bold text-[#143d23] mt-1.5">Rp 495.000</p>
                    </div>
                </div>

                <!-- Document Transactions Table -->
                <div class="mt-6 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#eaf0eb] text-[11px] font-semibold text-[#3b4a3f]">
                                <th class="py-2.5 px-3">Pesanan / tanggal</th>
                                <th class="py-2.5 px-3">Pelanggan / produk &amp; batch</th>
                                <th class="py-2.5 px-3 w-[120px]">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="pdf-doc-tbody" class="divide-y divide-[#ece8df] text-[11.5px]">
                            <!-- Rendered by JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Catatan Footer inside Document -->
                <div class="mt-8">
                    <p class="text-[11.5px] font-bold text-[#1e5631]">Catatan</p>
                    <p class="text-[11.5px] text-[#5e645d] mt-1 leading-relaxed">
                        Hanya transaksi lunas / selesai yang dihitung. Transaksi dibatalkan dikecualikan. Kode batch pada tabel menggunakan awalan BATCH-.
                    </p>
                </div>

                <!-- Document Bottom Page Info -->
                <div class="mt-6 flex items-center justify-between text-[10.5px] text-[#888e88]">
                    <span>TYP-Care · Dokumen simulasi operasional</span>
                    <span>1 / 1</span>
                </div>
            </div>

            <!-- Bottom Footnote -->
            <p class="mt-4 text-[12.5px] text-[#5e645d]">
                Ekspor PDF otomatis hanya dapat dilakukan apabila terdapat data pembelian pada periode tanggal yang dipilih.
            </p>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 4: Validasi Ekspor PDF (Hanya aktif jika ada data pembelian)  -->
    <!-- =================================================================== -->
    <div id="export-info-modal" onclick="if(event.target === this) closeExportInfoModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Laporan belum dapat diekspor
                </h3>
                <button
                    type="button"
                    onclick="closeExportInfoModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p id="export-empty-reason" class="text-[15px] text-[#5e645d] mt-3 leading-relaxed">
                Belum ada data pembelian pada tanggal atau periode yang dipilih.
            </p>

            <p class="text-[15px] text-[#5e645d] mt-4 leading-relaxed">
                Ekspor dokumen PDF hanya dapat dilakukan apabila terdapat minimal 1 transaksi pembelian lunas sesuai periode tanggal yang diterapkan.
            </p>

            <button
                type="button"
                onclick="backToPdfPreviewFromExportInfo()"
                class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
            >
                Kembali ke pratinjau
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
<script>
    const MONTHS_SHORT_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const MONTHS_LONG_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function addDays(base, days) {
        const d = new Date(base.getFullYear(), base.getMonth(), base.getDate());
        d.setDate(d.getDate() + days);
        return d;
    }

    function formatDateMed(d) {
        return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_SHORT_ID[d.getMonth()]} ${d.getFullYear()}`;
    }

    function formatDateLong(d) {
        return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_LONG_ID[d.getMonth()]} ${d.getFullYear()}`;
    }

    function formatYmdShort(d) {
        return `${String(d.getFullYear()).slice(-2)}${String(d.getMonth() + 1).padStart(2, '0')}${String(d.getDate()).padStart(2, '0')}`;
    }

    function formatYmdFull(d) {
        return `${d.getFullYear()}${String(d.getMonth() + 1).padStart(2, '0')}${String(d.getDate()).padStart(2, '0')}`;
    }

    function formatIsoDate(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    function parseIsoDate(isoStr) {
        if (!isoStr) return null;
        const parts = isoStr.split('-');
        if (parts.length !== 3) return null;
        const y = parseInt(parts[0], 10);
        const m = parseInt(parts[1], 10) - 1;
        const d = parseInt(parts[2], 10);
        if (isNaN(y) || isNaN(m) || isNaN(d)) return null;
        return new Date(y, m, d);
    }

    function parseMedDateId(medStr) {
        if (!medStr) return null;
        const parts = medStr.trim().split(/\s+/);
        if (parts.length !== 3) return null;
        const day = parseInt(parts[0], 10);
        const monthIdx = MONTHS_SHORT_ID.findIndex(m => m.toLowerCase() === parts[1].toLowerCase());
        const year = parseInt(parts[2], 10);
        if (isNaN(day) || monthIdx < 0 || isNaN(year)) return null;
        return new Date(year, monthIdx, day);
    }

    function formatRangeLabel(startDate, endDate) {
        const sDay = String(startDate.getDate()).padStart(2, '0');
        const eDay = String(endDate.getDate()).padStart(2, '0');
        const sMonth = MONTHS_LONG_ID[startDate.getMonth()];
        const eMonth = MONTHS_LONG_ID[endDate.getMonth()];
        const sYear = startDate.getFullYear();
        const eYear = endDate.getFullYear();

        if (sYear === eYear && startDate.getMonth() === endDate.getMonth() && startDate.getDate() === endDate.getDate()) {
            return `${sDay} ${sMonth} ${sYear}`;
        }
        if (sYear === eYear && startDate.getMonth() === endDate.getMonth()) {
            return `${sDay} – ${eDay} ${sMonth} ${sYear}`;
        }
        return `${sDay} ${sMonth} ${sYear} – ${eDay} ${eMonth} ${eYear}`;
    }

    const TODAY_REALTIME = new Date();
    const FIRST_OF_MONTH = new Date(TODAY_REALTIME.getFullYear(), TODAY_REALTIME.getMonth(), 1);

    let customStartIso = formatIsoDate(FIRST_OF_MONTH);
    let customEndIso = formatIsoDate(TODAY_REALTIME);

    function loadLiveReportRows() {
        try {
            const storedOrders = JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
            return storedOrders
                .filter(o => o.shippingStatus !== 'Dibatalkan')
                .map(o => {
                    const items = Array.isArray(o.items) ? o.items : [];
                    const bottles = Number(o.bottles || items.reduce((s, it) => s + Number(it.qty || 0), 0));
                    const subtotal = Number(o.grandTotal || o.subtotal || 0);
                    const productBreakdown = items.length
                        ? items.map(it => `${it.name} × ${it.qty}`).join(' / ')
                        : '-';
                    const batchDetail = items.length
                        ? items.map(it => `${(it.batch || 'KA-01').replace(/^BATCH-/, '')} · ${it.qty}`).join(' / ')
                        : '-';
                    const pdfBatchCode = items.length
                        ? items.map(it => (it.batch || 'KA-01').replace(/^BATCH-/, '')).join(' / ')
                        : '-';

                    const dateStr = o.dateDisplay || formatDateMed(TODAY_REALTIME);
                    const dateObj = parseMedDateId(dateStr) || new Date(TODAY_REALTIME.getFullYear(), TODAY_REALTIME.getMonth(), TODAY_REALTIME.getDate());

                    return {
                        id: o.code || '-',
                        status: o.shippingStatus || 'Menunggu Konfirmasi',
                        date: dateStr,
                        dateIso: formatIsoDate(dateObj),
                        customer: o.customer || 'Pelanggan',
                        productBreakdown,
                        batchDetail,
                        pdfBatchCode,
                        bottles,
                        method: o.paymentMethod || 'QRIS',
                        subtotal
                    };
                });
        } catch (e) {
            return [];
        }
    }

    const PERIOD_PRESETS = [
        {
            mode: 'range',
            buttonTitle: `Periode ${formatRangeLabel(FIRST_OF_MONTH, TODAY_REALTIME)}`,
            label: formatRangeLabel(FIRST_OF_MONTH, TODAY_REALTIME),
            filterDate: null
        },
        {
            mode: 'daily',
            buttonTitle: `Harian ${String(TODAY_REALTIME.getDate()).padStart(2, '0')} ${MONTHS_LONG_ID[TODAY_REALTIME.getMonth()]}`,
            label: `${formatDateLong(TODAY_REALTIME)}`,
            filterDate: formatDateMed(TODAY_REALTIME)
        }
    ];

    let currentPresetIndex = 0;
    let currentFilteredReportRows = [];
    let currentReportTotalBottles = 0;
    let currentReportTotalRevenue = 0;
    let currentReportPeriodLabel = '';

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('period-start-date').value = customStartIso;
        document.getElementById('period-end-date').value = customEndIso;
        document.getElementById('period-btn-0').textContent = PERIOD_PRESETS[0].buttonTitle;
        document.getElementById('period-btn-1').textContent = PERIOD_PRESETS[1].buttonTitle;
        document.getElementById('report-period-label').textContent = PERIOD_PRESETS[0].label;
        document.getElementById('pdf-doc-print-date').textContent = `Dicetak: ${formatDateLong(TODAY_REALTIME)}`;
        updateCustomPeriodPreview();
        applyPeriodFilter(false);
    });

    function toggleMobileSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function filterRowsByDateRange(rows, startIso, endIso) {
        return rows.filter(r => r.dateIso >= startIso && r.dateIso <= endIso);
    }

    function updateCustomPeriodPreview() {
        const startVal = document.getElementById('period-start-date').value;
        const endVal = document.getElementById('period-end-date').value;
        const errEl = document.getElementById('period-date-error');

        const startObj = parseIsoDate(startVal);
        const endObj = parseIsoDate(endVal);

        if (!startObj || !endObj || endObj < startObj) {
            errEl.classList.remove('hidden');
            return false;
        }

        errEl.classList.add('hidden');
        const label = formatRangeLabel(startObj, endObj);
        document.getElementById('period-btn-0').textContent = `Periode ${label}`;

        const allRows = loadLiveReportRows();
        const inRange = filterRowsByDateRange(allRows, startVal, endVal);
        const rev = inRange.reduce((s, r) => s + r.subtotal, 0);
        const meta0 = document.getElementById('period-meta-0');
        if (meta0) meta0.textContent = `${inRange.length} transaksi · ${formatRupiah(rev)}`;
        return true;
    }

    function openPeriodSelectModal() {
        document.getElementById('period-start-date').value = customStartIso;
        document.getElementById('period-end-date').value = customEndIso;
        updateCustomPeriodPreview();

        const allRows = loadLiveReportRows();
        const todayRows = allRows.filter(r => r.date === formatDateMed(TODAY_REALTIME));
        const totalTodayRev = todayRows.reduce((s, r) => s + r.subtotal, 0);
        const meta1 = document.getElementById('period-meta-1');
        if (meta1) meta1.textContent = `${todayRows.length} transaksi · ${formatRupiah(totalTodayRev)}`;

        const modal = document.getElementById('period-select-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePeriodSelectModal() {
        const modal = document.getElementById('period-select-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function chooseCustomPeriodFromModal() {
        if (!updateCustomPeriodPreview()) {
            return;
        }
        customStartIso = document.getElementById('period-start-date').value;
        customEndIso = document.getElementById('period-end-date').value;

        const startObj = parseIsoDate(customStartIso);
        const endObj = parseIsoDate(customEndIso);
        const label = formatRangeLabel(startObj, endObj);

        PERIOD_PRESETS[0].label = label;
        PERIOD_PRESETS[0].buttonTitle = `Periode ${label}`;

        currentPresetIndex = 0;
        document.getElementById('report-period-label').textContent = label;
        closePeriodSelectModal();
        applyPeriodFilter(false);
    }

    function choosePeriodFromModal(index) {
        currentPresetIndex = index;
        document.getElementById('report-period-label').textContent = PERIOD_PRESETS[currentPresetIndex].label;
        closePeriodSelectModal();
        applyPeriodFilter(false);
    }

    function applyPeriodFilter(showConfirmModal) {
        const allRows = loadLiveReportRows();
        const rangeRows = filterRowsByDateRange(allRows, customStartIso, customEndIso);
        const todayRows = allRows.filter(r => r.date === formatDateMed(TODAY_REALTIME));

        const totalRangeRev = rangeRows.reduce((s, r) => s + r.subtotal, 0);
        const totalTodayRev = todayRows.reduce((s, r) => s + r.subtotal, 0);

        const meta0 = document.getElementById('period-meta-0');
        if (meta0) meta0.textContent = `${rangeRows.length} transaksi · ${formatRupiah(totalRangeRev)}`;
        const meta1 = document.getElementById('period-meta-1');
        if (meta1) meta1.textContent = `${todayRows.length} transaksi · ${formatRupiah(totalTodayRev)}`;

        const preset = PERIOD_PRESETS[currentPresetIndex];
        const filtered = preset.mode === 'daily'
            ? todayRows
            : rangeRows;

        let totalBottles = 0;
        let totalRevenue = 0;

        const rowsHtml = filtered.map(row => {
            totalBottles += row.bottles;
            totalRevenue += row.subtotal;

            return `
                <tr class="hover:bg-[#faf9f5]/60 transition">
                    <td class="py-4 pl-4 pr-4">
                        <div class="font-bold text-[12.5px] text-[#18221b]">${row.id}</div>
                        <div class="text-[11px] text-[#8c9188] mt-1">${row.status}</div>
                    </td>
                    <td class="py-4 px-4 text-[#5a6057]">${row.date}</td>
                    <td class="py-4 px-4">
                        <div class="font-bold text-[13px] text-[#18221b]">${row.customer}</div>
                        <div class="font-mono-code text-[11px] text-[#8c9188] mt-1">${row.batchDetail}</div>
                    </td>
                    <td class="py-4 px-4 text-[#5a6057]">${row.method}</td>
                    <td class="py-4 pl-4 pr-4 font-bold text-[13px] text-[#18221b]">${formatRupiah(row.subtotal)}</td>
                </tr>
            `;
        });

        document.getElementById('reports-tbody').innerHTML = rowsHtml.length
            ? rowsHtml.join('')
            : `<tr><td colspan="5" class="py-8 text-center text-xs text-[#8c9188]">Belum ada transaksi penjualan pada periode ini.</td></tr>`;

        document.getElementById('report-kpi-tx').textContent = filtered.length;
        document.getElementById('report-kpi-bottles').textContent = totalBottles;
        document.getElementById('report-kpi-revenue').textContent = formatRupiah(totalRevenue);

        // Simpan state hasil filter terakhir untuk validasi & ekspor PDF
        currentFilteredReportRows = filtered;
        currentReportTotalBottles = totalBottles;
        currentReportTotalRevenue = totalRevenue;
        currentReportPeriodLabel = preset.label;

        const exportBtn = document.getElementById('pdf-export-action-btn');
        if (exportBtn) {
            if (filtered.length > 0) {
                exportBtn.className = 'bg-[#1e4930] hover:bg-[#163824] text-white font-bold text-[13.5px] px-5 py-2.5 rounded-xl transition cursor-pointer';
            } else {
                exportBtn.className = 'bg-[#e4ece6] hover:bg-[#d6e2d9] text-[#526658] font-bold text-[13.5px] px-5 py-2.5 rounded-xl transition cursor-pointer';
            }
        }

        // Update PDF Document Preview
        document.getElementById('pdf-doc-period').textContent = preset.label;
        document.getElementById('pdf-tx-count').textContent = `${filtered.length}`;
        document.getElementById('pdf-bottle-count').textContent = `${totalBottles}`;
        document.getElementById('pdf-revenue-total').textContent = formatRupiah(totalRevenue);

        document.getElementById('pdf-doc-tbody').innerHTML = filtered.length
            ? filtered.map(row => `
                <tr>
                    <td class="py-3.5 px-3 align-top">
                        <div class="font-bold text-[#143d23]">${row.id}</div>
                        <div class="text-[11px] text-[#687069] mt-1">${row.date}</div>
                        <div class="text-[11px] text-[#687069] mt-0.5">${row.method}</div>
                    </td>
                    <td class="py-3.5 px-3 align-top">
                        <div class="font-bold text-[#18221b]">${row.customer}</div>
                        <div class="text-[11px] text-[#4a524b] mt-1">${row.productBreakdown}</div>
                        <div class="font-mono-code text-[10.5px] text-[#7a7f76] mt-1">${row.pdfBatchCode}</div>
                    </td>
                    <td class="py-3.5 px-3 align-top font-bold text-[#18221b]">
                        ${formatRupiah(row.subtotal)}
                    </td>
                </tr>
            `).join('')
            : `<tr><td colspan="3" class="py-6 text-center text-[11.5px] text-[#8c9188]">Belum ada transaksi penjualan pada periode ini.</td></tr>`;

        if (showConfirmModal) {
            const modal = document.getElementById('filter-applied-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeFilterAppliedModal() {
        const modal = document.getElementById('filter-applied-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openPdfPreviewModal() {
        const modal = document.getElementById('pdf-preview-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePdfPreviewModal() {
        const modal = document.getElementById('pdf-preview-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function handleExportReportPdf() {
        // Validasi ketat: hanya bisa ekspor PDF apabila ada data pembelian sesuai tanggal/periode terpilih
        if (!currentFilteredReportRows || currentFilteredReportRows.length === 0) {
            const reasonEl = document.getElementById('export-empty-reason');
            if (reasonEl) {
                reasonEl.textContent = `Belum ada data pembelian pada periode "${currentReportPeriodLabel || '-'}".`;
            }
            openExportInfoModal();
            return;
        }

        const safeFileName = `Laporan_Penjualan_TYP_Care_${(currentReportPeriodLabel || 'Periode').replace(/[^a-zA-Z0-9]+/g, '_')}.pdf`;

        // Ekspor PDF asli menggunakan jsPDF + autoTable
        if (window.jspdf && window.jspdf.jsPDF) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
            const pageWidth = doc.internal.pageSize.getWidth();

            // Header Dokumen
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(18);
            doc.setTextColor(20, 61, 35);
            doc.text('UMKM TYP HERBAL DRINK', 18, 22);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(10.5);
            doc.setTextColor(104, 112, 105);
            doc.text('TYP-Care · Laporan Penjualan', 18, 28);

            // Garis pembatas hijau tua
            doc.setDrawColor(20, 61, 35);
            doc.setLineWidth(0.7);
            doc.line(18, 33, pageWidth - 18, 33);

            // Metadata Periode & Tanggal Cetak
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8.5);
            doc.setTextColor(104, 112, 105);
            doc.text('PERIODE', 18, 41);

            doc.setFontSize(11.5);
            doc.setTextColor(24, 34, 27);
            doc.text(currentReportPeriodLabel, 18, 47);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9.5);
            doc.setTextColor(104, 112, 105);
            doc.text(`Dicetak: ${formatDateLong(new Date())}`, pageWidth - 18, 41, { align: 'right' });
            doc.text('Pengelola: Rinaldi Mulya Putra', pageWidth - 18, 46.5, { align: 'right' });

            // 3 Kartu Ringkasan KPI
            const boxY = 55;
            const boxW = (pageWidth - 36 - 8) / 3;
            const boxH = 20;
            const kpis = [
                { label: 'Transaksi lunas', value: String(currentFilteredReportRows.length) },
                { label: 'Botol terjual', value: String(currentReportTotalBottles) },
                { label: 'Pendapatan penjualan', value: formatRupiah(currentReportTotalRevenue) }
            ];

            kpis.forEach((kpi, idx) => {
                const bx = 18 + idx * (boxW + 4);
                doc.setFillColor(242, 245, 242);
                doc.roundedRect(bx, boxY, boxW, boxH, 3, 3, 'F');

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8.5);
                doc.setTextColor(104, 112, 105);
                doc.text(kpi.label, bx + 4, boxY + 6.5);

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(13.5);
                doc.setTextColor(20, 61, 35);
                doc.text(kpi.value, bx + 4, boxY + 15);
            });

            // Tabel Rincian Transaksi & Batch FEFO
            const tableBody = currentFilteredReportRows.map(row => [
                `${row.id}\n${row.date}\n${row.method}`,
                `${row.customer}\n${row.productBreakdown}\nBatch: ${row.pdfBatchCode}`,
                formatRupiah(row.subtotal)
            ]);

            doc.autoTable({
                startY: 82,
                margin: { left: 18, right: 18 },
                head: [['Pesanan / tanggal', 'Pelanggan / produk & batch', 'Subtotal']],
                body: tableBody,
                theme: 'grid',
                headStyles: {
                    fillColor: [234, 240, 235],
                    textColor: [59, 74, 63],
                    fontStyle: 'bold',
                    fontSize: 9.5,
                    cellPadding: 3.5
                },
                bodyStyles: {
                    textColor: [24, 34, 27],
                    fontSize: 9,
                    cellPadding: 3.5,
                    valign: 'top'
                },
                columnStyles: {
                    0: { cellWidth: 44 },
                    1: { cellWidth: 'auto' },
                    2: { cellWidth: 34, halign: 'right', fontStyle: 'bold' }
                },
                styles: {
                    lineColor: [236, 232, 223],
                    lineWidth: 0.25
                }
            });

            // Catatan & Footer Bawah
            const finalY = (doc.lastAutoTable ? doc.lastAutoTable.finalY : 120) + 12;
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(9.5);
            doc.setTextColor(30, 86, 49);
            doc.text('Catatan', 18, finalY);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8.5);
            doc.setTextColor(94, 100, 93);
            doc.text(
                'Hanya transaksi lunas / selesai yang dihitung. Transaksi dibatalkan dikecualikan. Kode batch pada tabel menggunakan awalan BATCH-.',
                18,
                finalY + 5,
                { maxWidth: pageWidth - 36 }
            );

            doc.setFontSize(8);
            doc.setTextColor(136, 142, 136);
            doc.text('TYP-Care · Dokumen Laporan Penjualan', 18, 284);
            doc.text('1 / 1', pageWidth - 18, 284, { align: 'right' });

            doc.save(safeFileName);
            return;
        }

        // Fallback cetak A4 bersih jika CDN jsPDF tidak tersedia (misal mode offline)
        const printWin = window.open('', '_blank', 'width=900,height=700');
        if (printWin) {
            const docFrame = document.querySelector('#pdf-preview-modal .bg-white.mx-auto');
            printWin.document.write(`
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="utf-8">
                    <title>${safeFileName}</title>
                    <style>
                        body { font-family: Arial, sans-serif; color: #18221b; padding: 28px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
                        th, td { border-bottom: 1px solid #ece8df; padding: 10px 8px; text-align: left; font-size: 12px; }
                        th { background: #eaf0eb; color: #3b4a3f; }
                    </style>
                </head>
                <body>${docFrame ? docFrame.innerHTML : ''}</body>
                </html>
            `);
            printWin.document.close();
            printWin.focus();
            printWin.print();
        }
    }

    function openExportInfoModal() {
        closePdfPreviewModal();
        const modal = document.getElementById('export-info-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeExportInfoModal() {
        const modal = document.getElementById('export-info-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function backToPdfPreviewFromExportInfo() {
        closeExportInfoModal();
        openPdfPreviewModal();
    }

    function resetDemoData() {
        currentPresetIndex = 0;
        customStartIso = formatIsoDate(FIRST_OF_MONTH);
        customEndIso = formatIsoDate(TODAY_REALTIME);
        PERIOD_PRESETS[0].label = formatRangeLabel(FIRST_OF_MONTH, TODAY_REALTIME);
        PERIOD_PRESETS[0].buttonTitle = `Periode ${PERIOD_PRESETS[0].label}`;
        document.getElementById('period-start-date').value = customStartIso;
        document.getElementById('period-end-date').value = customEndIso;
        document.getElementById('period-btn-0').textContent = PERIOD_PRESETS[0].buttonTitle;
        localStorage.removeItem('typ_herbal_orders');
        localStorage.removeItem('typ_herbal_admin_batches');
        localStorage.removeItem('typ_herbal_admin_products');
        localStorage.removeItem('typ_herbal_cart');
        document.getElementById('report-period-label').textContent = PERIOD_PRESETS[0].label;
        closePeriodSelectModal();
        closeFilterAppliedModal();
        closePdfPreviewModal();
        closeExportInfoModal();
        applyPeriodFilter(false);
    }
</script>
@endpush
