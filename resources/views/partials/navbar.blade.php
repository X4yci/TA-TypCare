<header class="sticky top-0 z-20 h-14 bg-[#1e4930] text-white px-5 sm:px-8 flex items-center justify-between border-b border-black/10">
    <!-- Left: Mobile Hamburger + Breadcrumb -->
    <div class="flex items-center gap-3">
        <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 -ml-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/10 focus:outline-none">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <nav aria-label="Breadcrumb" class="flex items-center text-[13px]">
            <span class="text-[#b8d0c1] font-medium">Backoffice</span>
            <span class="text-[#6f967f] mx-2.5">/</span>
            <span class="text-white font-semibold">@yield('breadcrumb', 'Dashboard')</span>
        </nav>
    </div>

    <!-- Right: Real-Time Date & Clock Badge + Notification Bell -->
    <div class="flex items-center gap-3">
        <div class="bg-white/[0.08] border border-white/[0.12] rounded-lg px-3.5 py-1.5 sm:min-w-[265px] flex items-center justify-between gap-2.5 text-xs text-[#e5f0e9]">
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-[#9ec4ad] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span id="realtime-navbar-date" class="font-medium">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
            </div>
            <span id="realtime-navbar-clock" class="font-mono-code text-[11px] text-[#95e2b2] font-semibold pl-2 border-l border-white/15">
                {{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
            </span>
        </div>

        <button
            type="button"
            onclick="openAdminNotificationModal()"
            aria-label="Notifikasi"
            class="relative p-1.5 rounded-lg text-[#d5e6dc] hover:text-white hover:bg-white/10 transition cursor-pointer"
        >
            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
        </button>
    </div>
</header>

<!-- =================================================================== -->
<!-- MODAL: Notifikasi stok (media_1795781712054_7b2e9396.png)           -->
<!-- =================================================================== -->
<div id="admin-notification-modal" onclick="if(event.target === this) closeAdminNotificationModal()" class="fixed inset-0 z-50 bg-black/45 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#e3ece5] w-full max-w-[540px] p-7 sm:p-8 shadow-2xl text-left">
        <div class="flex items-start justify-between gap-4">
            <h3 class="text-[25px] sm:text-[27px] font-bold text-[#143d23] tracking-tight leading-snug">
                Notifikasi stok
            </h3>
            <button
                type="button"
                onclick="closeAdminNotificationModal()"
                class="bg-[#eaf0eb] hover:bg-[#dce6de] text-[#1d4d2e] font-bold text-[14px] px-5 py-2.5 rounded-xl transition cursor-pointer shrink-0"
            >
                Tutup
            </button>
        </div>

        <p id="notif-stok-timestamp" class="text-[15px] text-[#5e645d] mt-3">
            Pembaruan operasional · 12 Nov 2026, 09.41 WIB
        </p>

        <div class="mt-6">
            <h4 id="notif-locked-title" class="text-[18px] font-bold text-[#a82323]">0 batch terkunci H-3</h4>
            <p id="notif-locked-desc" class="text-[15px] text-[#5e645d] mt-1.5">
                Belum ada batch terkunci H-3 saat ini.
            </p>
        </div>

        <div class="mt-5">
            <h4 id="notif-warning-title" class="text-[18px] font-bold text-[#8c4b14]">0 batch warning H-6</h4>
            <p id="notif-warning-desc" class="text-[15px] text-[#5e645d] mt-1.5">
                Belum ada peringatan batch atau pesanan masuk.
            </p>
        </div>

        <button
            type="button"
            onclick="handleViewAlertDetailFromNotif()"
            class="mt-6 w-full bg-[#dc7653] hover:bg-[#c96543] text-[#1c1917] font-bold text-[15px] px-5 py-3.5 rounded-xl text-left transition cursor-pointer"
        >
            Lihat detail peringatan
        </button>
    </div>
</div>

<script>
    function openAdminNotificationModal() {
        let storedBatches = [];
        let storedOrders = [];
        try {
            storedBatches = JSON.parse(localStorage.getItem('typ_herbal_admin_batches') || '[]');
            storedOrders = JSON.parse(localStorage.getItem('typ_herbal_orders') || '[]');
        } catch (e) {}

        const locked = storedBatches.filter(b => Number(b.daysLeft) <= 3);
        const warning = storedBatches.filter(b => Number(b.daysLeft) > 3 && Number(b.daysLeft) <= 7);
        const activeOrders = storedOrders.filter(o => o.shippingStatus !== 'Dibatalkan' && o.shippingStatus !== 'Selesai');

        const lt = document.getElementById('notif-locked-title');
        const ld = document.getElementById('notif-locked-desc');
        const wt = document.getElementById('notif-warning-title');
        const wd = document.getElementById('notif-warning-desc');

        if (lt && ld) {
            lt.textContent = `${locked.length} batch terkunci H-3`;
            ld.textContent = locked.length > 0
                ? `${locked.reduce((s, b) => s + Number(b.stock || 0), 0)} botol dikecualikan dari katalog.`
                : 'Belum ada batch terkunci H-3 saat ini.';
        }

        if (wt && wd) {
            wt.textContent = `${warning.length} batch warning H-6`;
            wd.textContent = activeOrders.length > 0
                ? `${activeOrders.length} pesanan pelanggan aktif menunggu diproses.`
                : (warning.length > 0 ? 'Segera prioritaskan batch warning sesuai urutan FEFO.' : 'Belum ada peringatan batch atau pesanan masuk.');
        }

        const modal = document.getElementById('admin-notification-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAdminNotificationModal() {
        const modal = document.getElementById('admin-notification-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function handleViewAlertDetailFromNotif() {
        closeAdminNotificationModal();
        if (typeof openAttentionBatchModal === 'function') {
            openAttentionBatchModal();
        } else {
            window.location.href = '{{ route("admin.dashboard") }}?open_attention=1';
        }
    }

    (function initAdminRealtimeClock() {
        const HARI_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const BULAN_PANJANG_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const BULAN_PENDEK_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function updateClocks() {
            const now = new Date();
            const hari = HARI_ID[now.getDay()];
            const tgl = String(now.getDate()).padStart(2, '0');
            const blnPanjang = BULAN_PANJANG_ID[now.getMonth()];
            const blnPendek = BULAN_PENDEK_ID[now.getMonth()];
            const thn = now.getFullYear();

            const jam = String(now.getHours()).padStart(2, '0');
            const mnt = String(now.getMinutes()).padStart(2, '0');
            const dtk = String(now.getSeconds()).padStart(2, '0');

            const navDateEl = document.getElementById('realtime-navbar-date');
            if (navDateEl) {
                navDateEl.textContent = `${hari}, ${tgl} ${blnPanjang} ${thn}`;
            }

            const navClockEl = document.getElementById('realtime-navbar-clock');
            if (navClockEl) {
                navClockEl.textContent = `${jam}:${mnt}:${dtk} WIB`;
            }

            const footerTimeEl = document.getElementById('realtime-footer-timestamp');
            if (footerTimeEl) {
                footerTimeEl.textContent = `Data real-time · ${tgl} ${blnPendek} ${thn}, ${jam}.${mnt}.${dtk} WIB`;
            }

            const notifTimeEl = document.getElementById('notif-stok-timestamp');
            if (notifTimeEl) {
                notifTimeEl.textContent = `Pembaruan operasional · ${tgl} ${blnPendek} ${thn}, ${jam}.${mnt} WIB`;
            }
        }

        updateClocks();
        setInterval(updateClocks, 1000);
    })();
</script>
