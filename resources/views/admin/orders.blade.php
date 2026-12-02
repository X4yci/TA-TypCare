@extends('layouts.admin')

@section('title', 'Pesanan & Tracking — TYP-Care Backoffice')
@section('breadcrumb', 'Pesanan & tracking')
@section('hide_footer', 'true')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-[25px] sm:text-[27px] font-bold text-[#18221b] tracking-tight leading-tight">Pesanan &amp; tracking</h2>
            <p class="text-[13.5px] text-[#6e736b] mt-1">Pantau pembayaran, alokasi batch, dan perjalanan pesanan pelanggan.</p>
        </div>

        <!-- Active Orders Badge -->
        <div class="bg-[#e8f1eb] border border-[#dce8e0] rounded-xl px-5 py-3.5 inline-flex items-baseline gap-3 self-start sm:self-center shrink-0">
            <span id="active-orders-count" class="text-[22px] font-bold text-[#1b4d2e] leading-none">0</span>
            <span class="text-xs font-medium text-[#4a6453]">pesanan aktif</span>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="mt-5 bg-white rounded-xl border border-[#e6e2d8] p-4 sm:px-5 sm:py-4 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="flex items-center gap-2 flex-wrap">
            <button
                type="button"
                data-filter="all"
                data-label="Semua pesanan"
                onclick="filterOrders('all', 'Semua pesanan')"
                class="order-filter-btn bg-[#dce8df] text-[#164225] font-bold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Semua
            </button>

            <button
                type="button"
                data-filter="Menunggu bayar"
                data-label="Menunggu bayar"
                onclick="filterOrders('Menunggu bayar', 'Menunggu bayar')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Menunggu bayar
            </button>

            <button
                type="button"
                data-filter="Sedang diracik"
                data-label="Diracik"
                onclick="filterOrders('Sedang diracik', 'Diracik')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Diracik
            </button>

            <button
                type="button"
                data-filter="Dikemas ice pack 4°C"
                data-label="Dikemas"
                onclick="filterOrders('Dikemas ice pack 4°C', 'Dikemas')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Dikemas
            </button>

            <button
                type="button"
                data-filter="Kurir menuju lokasi"
                data-label="Dikirim"
                onclick="filterOrders('Kurir menuju lokasi', 'Dikirim')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Dikirim
            </button>

            <button
                type="button"
                data-filter="Selesai"
                data-label="Selesai"
                onclick="filterOrders('Selesai', 'Selesai')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Selesai
            </button>

            <button
                type="button"
                data-filter="Dibatalkan"
                data-label="Dibatalkan"
                onclick="filterOrders('Dibatalkan', 'Dibatalkan')"
                class="order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer"
            >
                Filter Dibatalkan
            </button>
        </div>

        <div class="mt-3 flex items-center gap-2 text-xs">
            <span class="text-[#7a7f76]">Menampilkan:</span>
            <span id="active-filter-label" class="font-bold text-[#1e5631]">Semua pesanan</span>
        </div>
    </div>

    <!-- Orders Table Card -->
    <div class="mt-4 bg-white rounded-xl border border-[#e6e2d8] p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ebf3ed] text-[11.5px] font-medium text-[#526658]">
                        <th class="py-3 pl-4 pr-4 rounded-l-lg">Pesanan / pelanggan</th>
                        <th class="py-3 px-4">Total bayar</th>
                        <th class="py-3 px-4">Payment gateway</th>
                        <th class="py-3 px-4">Status pengiriman</th>
                        <th class="py-3 pl-4 pr-4 rounded-r-lg w-[160px]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="orders-tbody" class="divide-y divide-[#ece8df] text-xs">
                    <!-- Rendered dynamically by JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Footnote -->
    <p class="mt-4 px-1 text-xs text-[#7a7f76]">
        Pembatalan sebelum selesai akan mengembalikan stok ke kode batch asal. Refund ditangani terpisah.
    </p>

    <!-- =================================================================== -->
    <!-- MODAL 1: Detail pesanan & pengiriman                                -->
    <!-- (media_1795780593238_b8b0a00a.png, cfc404d5, 6b5fad0d, ff9a21c1)    -->
    <!-- =================================================================== -->
    <div id="order-detail-modal" onclick="if(event.target === this) closeOrderDetailModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[660px] p-7 sm:p-8 shadow-2xl my-auto">
            <!-- Header Row -->
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                        Detail pesanan &amp; pengiriman
                    </h3>
                    <p id="detail-order-code-resi" class="text-[14.5px] text-[#6e746d] mt-2">
                        TYP-261112-001 · Resi TYP-MLG-001
                    </p>
                </div>
                <button
                    type="button"
                    onclick="closeOrderDetailModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <!-- Customer Address & WhatsApp Box -->
            <div class="mt-5 bg-[#f2f5f2] rounded-2xl p-5">
                <h4 id="detail-customer-name" class="text-[18px] font-bold text-[#18221b]">Nadia Putri</h4>
                <p id="detail-customer-address" class="text-[14.5px] text-[#5e645d] mt-1.5">
                    Jl. Kawi No. 18, Klojen, Kota Malang
                </p>
                <p id="detail-customer-wa" class="text-[13px] text-[#6e746d] mt-1.5">
                    WhatsApp: +62 812-3456-7801 · Data pelanggan contoh
                </p>
            </div>

            <!-- Payment Gateway & Total Bayar 2-Col Row -->
            <div class="mt-5 grid grid-cols-2 gap-4 items-end">
                <div>
                    <p class="text-[11.5px] font-bold uppercase tracking-[0.05em] text-[#6e746d]">PAYMENT GATEWAY</p>
                    <p id="detail-payment-method" class="text-[16px] font-bold text-[#1e5631] mt-1.5">
                        Lunas · QRIS
                    </p>
                </div>
                <div class="pl-4 sm:pl-12">
                    <p class="text-[11.5px] font-bold uppercase tracking-[0.05em] text-[#6e746d]">TOTAL BAYAR</p>
                    <p id="detail-total-bayar" class="text-[22px] sm:text-[24px] font-bold text-[#143d23] mt-1 leading-none">
                        Rp 150.000
                    </p>
                </div>
            </div>

            <!-- FEFO Allocation Box -->
            <div class="mt-5 bg-[#f2f5f2] rounded-2xl p-5">
                <p id="detail-fefo-title" class="text-[13.5px] font-bold text-[#1e5631]">
                    Alokasi FEFO · 10 botol
                </p>
                <div id="detail-fefo-items" class="mt-2.5 space-y-1.5 text-[15px] text-[#1c241e]">
                    <!-- Populated by JS -->
                </div>
            </div>

            <!-- Tracking Delivery Stepper -->
            <div class="mt-6">
                <h4 class="text-[18px] font-bold text-[#18221b]">Tracking delivery</h4>

                <!-- 5-Step Circles & Connecting Lines -->
                <div id="detail-stepper-container" class="mt-4">
                    <!-- Rendered dynamically by JS -->
                </div>

                <!-- Status Pesanan Row -->
                <div class="mt-5 flex items-baseline gap-6">
                    <span class="text-[13.5px] text-[#6e746d]">Status pesanan</span>
                    <span id="detail-current-status-text" class="text-[16.5px] font-bold text-[#9a5018]">
                        Sedang diracik
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-5 space-y-3">
                <button
                    type="button"
                    id="detail-advance-btn"
                    onclick="advanceOrderDeliveryStep()"
                    class="w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Kemas dengan ice pack 4&deg;C
                </button>

                <button
                    type="button"
                    id="detail-cancel-trigger-btn"
                    onclick="openCancelOrderConfirmModal()"
                    class="w-full bg-[#fdf0f0] hover:bg-[#fae2e2] text-[#b42323] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Batalkan &amp; kembalikan stok
                </button>
            </div>

            <!-- Footnote -->
            <p class="mt-4 text-[12.5px] text-[#7a7f76]">
                Simulasi tahapan kurir · tidak menghubungi kurir atau payment gateway.
            </p>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- MODAL 2: Batalkan pesanan ini?                                      -->
    <!-- (media_1795780592391_207bdd6d.png, c811f381, 64bcfea2)              -->
    <!-- =================================================================== -->
    <div id="cancel-order-modal" onclick="if(event.target === this) closeCancelOrderModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                    Batalkan pesanan ini?
                </h3>
                <button
                    type="button"
                    onclick="closeCancelOrderModal()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
                >
                    Tutup
                </button>
            </div>

            <p id="cancel-order-code-customer" class="text-[15.5px] text-[#5e645d] mt-3">
                TYP-261112-001 · Nadia Putri
            </p>

            <p id="cancel-order-description" class="text-[15px] text-[#5e645d] mt-4 leading-relaxed">
                10 botol akan dikembalikan ke kode batch asal. Pesanan dikeluarkan dari pendapatan lunas dan jumlah pesanan aktif.
            </p>

            <p class="text-[13.5px] font-medium text-[#9a5018] mt-4">
                Refund payment gateway tidak diproses oleh prototipe.
            </p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <button
                    type="button"
                    onclick="backToOrderDetailFromCancel()"
                    class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Kembali ke detail
                </button>

                <button
                    type="button"
                    onclick="confirmCancelOrder()"
                    class="bg-[#fdf0f0] hover:bg-[#fae2e2] text-[#b42323] font-bold text-[14.5px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
                >
                    Ya, batalkan pesanan
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const MONTHS_SHORT_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function addDays(base, days) {
        const d = new Date(base.getFullYear(), base.getMonth(), base.getDate());
        d.setDate(d.getDate() + days);
        return d;
    }

    function formatDateMed(d) {
        return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_SHORT_ID[d.getMonth()]} ${d.getFullYear()}`;
    }

    function formatYmdShort(d) {
        return `${String(d.getFullYear()).slice(-2)}${String(d.getMonth() + 1).padStart(2, '0')}${String(d.getDate()).padStart(2, '0')}`;
    }

    function formatYmdFull(d) {
        return `${d.getFullYear()}${String(d.getMonth() + 1).padStart(2, '0')}${String(d.getDate()).padStart(2, '0')}`;
    }

    function formatRpOrders(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function loadStoredOrders() {
        try {
            const raw = JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
            return raw.map((o, i) => {
                const items = Array.isArray(o.items) ? o.items : [];
                const bottles = Number(o.bottles || items.reduce((s, it) => s + Number(it.qty || 0), 0));
                const grandTotal = Number(o.grandTotal || o.subtotal || 0);
                const fefoAllocations = items.length
                    ? items.map(it => `${it.name} × ${it.qty} · ${it.batch || 'BATCH-TYP-01'}`)
                    : ['Alokasi FEFO tersedia'];

                return {
                    ...o,
                    code: o.code || `TYP-00${i + 1}`,
                    resi: o.resi || `TYP-MLG-00${i + 1}`,
                    customer: o.customer || 'Pelanggan',
                    address: o.address || 'Kota Malang',
                    area: o.area || 'Kota Malang',
                    whatsapp: o.phone || o.whatsapp || '-',
                    totalFormatted: formatRpOrders(grandTotal),
                    bottles,
                    qtyDate: `${bottles} botol · ${o.dateDisplay || formatDateMed(new Date())}`,
                    paymentStatus: o.paymentStatus || 'Lunas',
                    paymentMethod: o.paymentMethod || 'QRIS',
                    paymentNote: o.paymentNote || 'Payment gateway terverifikasi',
                    step: Number(o.step || 1),
                    shippingStatus: o.shippingStatus || 'Menunggu Konfirmasi',
                    shippingNote: o.shippingNote || 'Alokasi batch FEFO tersedia',
                    fefoAllocations
                };
            });
        } catch (e) {
            return [];
        }
    }

    function saveStoredOrders() {
        localStorage.setItem('typ_herbal_orders', JSON.stringify(ordersData));
    }

    const DELIVERY_STEPS = [
        { step: 1, line1: 'Pembayaran', line2: 'terverifikasi', statusName: 'Menunggu Konfirmasi', nextActionLabel: 'Mulai racik pesanan' },
        { step: 2, line1: 'Sedang', line2: 'diracik', statusName: 'Sedang diracik', nextActionLabel: 'Kemas dengan ice pack 4°C' },
        { step: 3, line1: 'Ice pack', line2: '4°C', statusName: 'Dikemas ice pack 4°C', nextActionLabel: 'Serahkan ke kurir' },
        { step: 4, line1: 'Kurir menuju', line2: 'lokasi', statusName: 'Kurir menuju lokasi', nextActionLabel: 'Tandai pesanan tiba' },
        { step: 5, line1: 'Tiba di', line2: 'tujuan', statusName: 'Selesai', nextActionLabel: null }
    ];

    let ordersData = loadStoredOrders();
    let currentOrderFilter = 'all';
    let selectedOrderIndex = -1;

    document.addEventListener('DOMContentLoaded', function () {
        renderOrdersTable();
    });

    function toggleMobileSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function filterOrders(filterValue, labelText) {
        currentOrderFilter = filterValue;
        document.getElementById('active-filter-label').textContent = labelText;

        const buttons = document.querySelectorAll('.order-filter-btn');
        buttons.forEach(btn => {
            if (btn.getAttribute('data-filter') === filterValue) {
                btn.className = 'order-filter-btn bg-[#dce8df] text-[#164225] font-bold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer';
            } else {
                btn.className = 'order-filter-btn bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-4 py-2.5 rounded-lg transition cursor-pointer';
            }
        });

        renderOrdersTable();
    }

    function renderOrdersTable() {
        const tbody = document.getElementById('orders-tbody');
        const activeCount = ordersData.filter(o => o.shippingStatus !== 'Selesai' && o.shippingStatus !== 'Dibatalkan').length;
        document.getElementById('active-orders-count').textContent = activeCount;

        const rows = [];
        ordersData.forEach((order, idx) => {
            const isMatch = currentOrderFilter === 'all'
                || order.shippingStatus === currentOrderFilter
                || (currentOrderFilter === 'Menunggu bayar' && order.shippingStatus === 'Menunggu Konfirmasi');
            if (!isMatch) {
                return;
            }

            let statusColor = 'text-[#b45309]';
            if (order.shippingStatus === 'Selesai') statusColor = 'text-[#1e6f3d]';
            else if (order.shippingStatus === 'Dibatalkan') statusColor = 'text-[#c53030]';

            rows.push(`
                <tr class="hover:bg-[#faf9f5]/60 transition">
                    <td class="py-4 pl-4 pr-4">
                        <div class="font-bold text-[13px] text-[#18221b]">${order.code}</div>
                        <div class="font-semibold text-[13px] text-[#18221b] mt-0.5">${order.customer}</div>
                        <div class="text-[11.5px] text-[#8c9188] mt-1">${order.area}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="font-bold text-[13.5px] text-[#18221b]">${order.totalFormatted}</div>
                        <div class="text-[11px] text-[#8c9188] mt-1">${order.qtyDate}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div>
                            <span class="font-bold text-[#1e6f3d]">${order.paymentStatus}</span>
                            <span class="text-[#5a6057]"> · ${order.paymentMethod}</span>
                        </div>
                        <div class="text-[11px] text-[#8c9188] mt-1">${order.paymentNote}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="font-bold ${statusColor}">${order.shippingStatus}</div>
                        <div class="text-[11px] text-[#7a7f76] mt-1">${order.shippingNote}</div>
                    </td>
                    <td class="py-4 pl-4 pr-4 whitespace-nowrap">
                        <button
                            type="button"
                            onclick="openOrderDetailModal(${idx})"
                            class="bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1e5631] font-semibold text-xs px-5 py-2.5 rounded-lg transition cursor-pointer"
                        >
                            Detail pesanan
                        </button>
                    </td>
                </tr>
            `);
        });

        tbody.innerHTML = rows.length
            ? rows.join('')
            : `<tr><td colspan="5" class="py-8 text-center text-xs text-[#8c9188]">${ordersData.length === 0 ? 'Belum ada pesanan masuk. Pesanan pelanggan yang dikonfirmasi akan tampil otomatis di sini.' : 'Tidak ada pesanan pada filter ini.'}</td></tr>`;
    }

    function renderDetailModalContent(order) {
        document.getElementById('detail-order-code-resi').textContent = `${order.code} · Resi ${order.resi}`;
        document.getElementById('detail-customer-name').textContent = order.customer;
        document.getElementById('detail-customer-address').textContent = order.address;
        document.getElementById('detail-customer-wa').textContent = `WhatsApp: ${order.whatsapp} · Data pelanggan contoh`;
        document.getElementById('detail-payment-method').textContent = `${order.paymentStatus} · ${order.paymentMethod}`;
        document.getElementById('detail-total-bayar').textContent = order.totalFormatted;
        document.getElementById('detail-fefo-title').textContent = `Alokasi FEFO · ${order.bottles} botol`;

        document.getElementById('detail-fefo-items').innerHTML = order.fefoAllocations
            .map(item => `<div>${item}</div>`)
            .join('');

        const isCancelled = order.shippingStatus === 'Dibatalkan';
        const activeStep = isCancelled ? 0 : (order.step || 2);

        // Render 5-step horizontal stepper matching screenshots
        const circlesRowHtml = [];
        const labelsRowHtml = [];

        DELIVERY_STEPS.forEach((s, i) => {
            const isDoneOrCurrent = !isCancelled && s.step <= activeStep;
            const circleClass = isDoneOrCurrent
                ? 'bg-[#1f5633] text-white'
                : 'bg-[#eaf0eb] text-[#687069]';
            const labelClass = isDoneOrCurrent
                ? 'text-[#1f5633] font-medium'
                : 'text-[#687069]';

            circlesRowHtml.push(`
                <div class="flex items-center ${i < DELIVERY_STEPS.length - 1 ? 'flex-1' : ''}">
                    <button
                        type="button"
                        onclick="setOrderStepDirectly(${s.step})"
                        title="Tahap ${s.step}: ${s.line1} ${s.line2}"
                        class="w-8 h-8 rounded-full ${circleClass} font-bold text-[13px] flex items-center justify-center shrink-0 transition cursor-pointer"
                    >
                        ${s.step}
                    </button>
                    ${i < DELIVERY_STEPS.length - 1 ? `
                        <div class="h-[2px] flex-1 mx-2 ${(!isCancelled && (s.step + 1) <= activeStep) ? 'bg-[#1f5633]' : 'bg-[#dfe5e0]'}"></div>
                    ` : ''}
                </div>
            `);

            labelsRowHtml.push(`
                <div class="${labelClass} text-[13px] leading-snug pr-2">
                    <div>${s.line1}</div>
                    <div>${s.line2}</div>
                </div>
            `);
        });

        document.getElementById('detail-stepper-container').innerHTML = `
            <div class="flex items-center w-full pr-6 sm:pr-12">
                ${circlesRowHtml.join('')}
            </div>
            <div class="grid grid-cols-5 gap-1 mt-2.5">
                ${labelsRowHtml.join('')}
            </div>
        `;

        // Update status text & action buttons
        const statusEl = document.getElementById('detail-current-status-text');
        const advanceBtn = document.getElementById('detail-advance-btn');
        const cancelTriggerBtn = document.getElementById('detail-cancel-trigger-btn');

        statusEl.textContent = order.shippingStatus;
        if (order.shippingStatus === 'Selesai') {
            statusEl.className = 'text-[16.5px] font-bold text-[#1e6f3d]';
        } else if (order.shippingStatus === 'Dibatalkan') {
            statusEl.className = 'text-[16.5px] font-bold text-[#b42323]';
        } else {
            statusEl.className = 'text-[16.5px] font-bold text-[#9a5018]';
        }

        const stepConfig = DELIVERY_STEPS.find(s => s.step === activeStep);
        if (!isCancelled && stepConfig && stepConfig.nextActionLabel) {
            advanceBtn.textContent = stepConfig.nextActionLabel;
            advanceBtn.classList.remove('hidden');
        } else {
            advanceBtn.classList.add('hidden');
        }

        if (isCancelled || order.shippingStatus === 'Selesai') {
            cancelTriggerBtn.classList.add('hidden');
        } else {
            cancelTriggerBtn.classList.remove('hidden');
        }
    }

    function openOrderDetailModal(index) {
        const order = ordersData[index];
        if (!order) return;
        selectedOrderIndex = index;

        renderDetailModalContent(order);

        const modal = document.getElementById('order-detail-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeOrderDetailModal() {
        const modal = document.getElementById('order-detail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function advanceOrderDeliveryStep() {
        if (selectedOrderIndex < 0 || !ordersData[selectedOrderIndex]) return;
        const order = ordersData[selectedOrderIndex];
        if (order.shippingStatus === 'Dibatalkan' || order.step >= 5) return;

        order.step += 1;
        const nextStepObj = DELIVERY_STEPS.find(s => s.step === order.step);
        if (nextStepObj) {
            order.shippingStatus = nextStepObj.statusName;
            order.shippingNote = order.step === 5 ? 'Pesanan telah diterima pelanggan' : 'Alokasi batch FEFO tersedia';
        }

        saveStoredOrders();
        renderDetailModalContent(order);
        renderOrdersTable();
    }

    function setOrderStepDirectly(targetStep) {
        if (selectedOrderIndex < 0 || !ordersData[selectedOrderIndex]) return;
        const order = ordersData[selectedOrderIndex];
        const stepObj = DELIVERY_STEPS.find(s => s.step === targetStep);
        if (!stepObj) return;

        order.step = targetStep;
        order.shippingStatus = stepObj.statusName;
        order.shippingNote = targetStep === 5 ? 'Pesanan telah diterima pelanggan' : 'Alokasi batch FEFO tersedia';

        saveStoredOrders();
        renderDetailModalContent(order);
        renderOrdersTable();
    }

    // Modal 2: Batalkan pesanan ini?
    function openCancelOrderConfirmModal() {
        if (selectedOrderIndex < 0 || !ordersData[selectedOrderIndex]) return;
        const order = ordersData[selectedOrderIndex];

        document.getElementById('cancel-order-code-customer').textContent = `${order.code} · ${order.customer}`;
        document.getElementById('cancel-order-description').textContent =
            `${order.bottles} botol akan dikembalikan ke kode batch asal. Pesanan dikeluarkan dari pendapatan lunas dan jumlah pesanan aktif.`;

        closeOrderDetailModal();

        const cancelModal = document.getElementById('cancel-order-modal');
        cancelModal.classList.remove('hidden');
        cancelModal.classList.add('flex');
    }

    function closeCancelOrderModal() {
        const cancelModal = document.getElementById('cancel-order-modal');
        cancelModal.classList.add('hidden');
        cancelModal.classList.remove('flex');
    }

    function backToOrderDetailFromCancel() {
        closeCancelOrderModal();
        if (selectedOrderIndex >= 0 && ordersData[selectedOrderIndex]) {
            openOrderDetailModal(selectedOrderIndex);
        }
    }

    function confirmCancelOrder() {
        if (selectedOrderIndex >= 0 && ordersData[selectedOrderIndex]) {
            ordersData[selectedOrderIndex].shippingStatus = 'Dibatalkan';
            ordersData[selectedOrderIndex].shippingNote = 'Stok dikembalikan ke kode batch asal';
            saveStoredOrders();
            renderOrdersTable();
        }
        closeCancelOrderModal();
    }

    function resetDemoData() {
        ordersData = [];
        localStorage.removeItem('typ_herbal_orders');
        localStorage.removeItem('typ_herbal_admin_batches');
        localStorage.removeItem('typ_herbal_admin_products');
        localStorage.removeItem('typ_herbal_cart');
        closeOrderDetailModal();
        closeCancelOrderModal();
        filterOrders('all', 'Semua pesanan');
    }
</script>
@endpush
