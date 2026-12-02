@php
    $uSession = session('auth_user');
    $uFullName = $uSession['name'] ?? ($fullName ?? 'Rinaldi Mulya Putra');
    $uShortName = explode(' ', trim($uFullName))[0] ?: 'Rinaldi';
    $uEmail = $uSession['email'] ?? 'rinaldi@gmail.com';
    $uPhone = $uSession['no_whatsapp'] ?? '0812-3456-7890';
    $uAddress = $uSession['alamat'] ?? 'Jl. Soekarno Hatta No. 18 Kota Malang, Jawa Timur 57148';
@endphp

<!-- Right: Simple User Profile Dropdown & Shopping Bag -->
<div class="flex items-center gap-3.5 relative">
    <!-- User Profile Trigger & Dropdown -->
    <div class="relative" id="user-profile-dropdown-root">
        <button
            type="button"
            id="user-profile-trigger"
            onclick="toggleUserProfileDropdown(event)"
            aria-expanded="false"
            class="inline-flex items-center gap-2 text-xs font-medium text-[#3b3935] hover:text-[#1e1e1c] px-2.5 py-1.5 rounded-full hover:bg-[#f5f1e8] transition cursor-pointer focus:outline-none"
        >
            <svg class="w-4 h-4 text-[#4a4843]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span id="nav-user-short-name">{{ $uShortName }}</span>
            <svg id="user-profile-chevron" class="w-3.5 h-3.5 text-[#7a766e] transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </button>

        <!-- Simple Dropdown Menu -->
        <div
            id="user-profile-menu"
            class="hidden absolute right-0 mt-2.5 w-[210px] bg-white rounded-2xl border border-[#e6e0d4] shadow-[0_10px_25px_rgba(24,34,27,0.09)] z-50 overflow-hidden select-none"
            onclick="event.stopPropagation()"
        >
            <!-- User Name & Email -->
            <div class="px-4 py-3 bg-[#faf8f4] border-b border-[#ece6da]">
                <p id="dropdown-user-fullname" class="text-xs font-bold text-[#1e1e1c] truncate">{{ $uFullName }}</p>
                <p id="dropdown-user-email" class="text-[11px] text-[#8c867c] truncate mt-0.5">{{ $uEmail }}</p>
            </div>

            <!-- Simple Menu Items -->
            <div class="p-1.5 text-xs">
                <button
                    type="button"
                    onclick="openUserModal('profile')"
                    class="w-full text-left px-3 py-2 rounded-xl text-[#2c2a27] hover:bg-[#f4f0e6] font-medium flex items-center gap-2.5 transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 text-[#24583c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Profil Saya</span>
                </button>

                <a
                    href="{{ route('my-orders') }}"
                    class="w-full text-left px-3 py-2 rounded-xl text-[#2c2a27] hover:bg-[#f4f0e6] font-medium flex items-center gap-2.5 transition"
                >
                    <svg class="w-3.5 h-3.5 text-[#24583c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>Pesanan Saya</span>
                </a>
            </div>

            <!-- Logout -->
            <div class="p-1.5 border-t border-[#ece6da]">
                <a
                    href="{{ route('logout') }}"
                    class="w-full px-3 py-2 rounded-xl font-semibold text-xs text-[#c53030] hover:bg-[#fde8e8] transition flex items-center gap-2.5"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </div>

    <div class="h-4 w-px bg-[#e5dfd3]"></div>

    <!-- Shopping Bag Button (Kosong di awal, terisi badge saat ada item di keranjang) -->
    <button
        type="button"
        onclick="openUserModal('cart')"
        aria-label="Keranjang"
        class="relative text-[#3b3935] hover:text-[#24583c] p-1.5 transition cursor-pointer"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
        <span
            id="navbar-cart-count-badge"
            class="hidden absolute -top-0.5 -right-1 min-w-[16px] h-[16px] px-1 rounded-full bg-[#2b6346] text-white text-[9.5px] font-bold leading-none flex items-center justify-center"
        >0</span>
    </button>
</div>

<!-- MODAL: PROFIL SAYA -->
<div id="user-modal-profile" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" onclick="closeAllUserModals()">
    <div class="bg-[#fdfcf9] rounded-2xl border border-[#ece6da] w-full max-w-sm p-6 shadow-xl text-xs" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-[#ece6da]">
            <h3 class="font-display text-lg font-bold text-[#1e1e1c]">Profil Saya</h3>
            <button type="button" onclick="closeAllUserModals()" class="text-[#7c766d] hover:text-[#1e1e1c] text-lg leading-none cursor-pointer">&times;</button>
        </div>

        <form onsubmit="saveUserProfileModal(event)" class="mt-4 space-y-3">
            <div>
                <label class="block font-semibold text-[#4a4843] mb-1">Nama lengkap</label>
                <input type="text" id="modal-profile-name" value="{{ $uFullName }}" required class="w-full bg-white border border-[#e5dfd3] rounded-xl px-3 py-2 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346]">
            </div>
            <div>
                <label class="block font-semibold text-[#4a4843] mb-1">Email</label>
                <input type="email" id="modal-profile-email" value="{{ $uEmail }}" required class="w-full bg-white border border-[#e5dfd3] rounded-xl px-3 py-2 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346]">
            </div>
            <div>
                <label class="block font-semibold text-[#4a4843] mb-1">No. WhatsApp</label>
                <input type="text" id="modal-profile-phone" value="{{ $uPhone }}" required class="w-full bg-white border border-[#e5dfd3] rounded-xl px-3 py-2 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346]">
            </div>
            <div>
                <label class="block font-semibold text-[#4a4843] mb-1">Alamat pengiriman</label>
                <input type="text" id="modal-profile-address" value="{{ $uAddress }}" required class="w-full bg-white border border-[#e5dfd3] rounded-xl px-3 py-2 text-xs text-[#1e1e1c] focus:outline-none focus:border-[#2b6346]">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeAllUserModals()" class="px-4 py-2 rounded-full border border-[#ded8cc] text-[#5c5852] font-semibold hover:bg-[#f2eee5] cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-full bg-[#2b6346] hover:bg-[#23523a] text-white font-semibold cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: KERANJANG BELANJA (Dinamis dari localStorage, dengan aksi +/- dan tombol Lanjut Order) -->
<div id="user-modal-cart" class="fixed inset-0 z-50 bg-black/50 hidden items-center justify-center p-4" onclick="closeAllUserModals()">
    <div class="bg-[#fdfcf9] rounded-2xl border border-[#ece6da] w-full max-w-md p-6 shadow-xl text-xs" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-[#ece6da]">
            <div>
                <h3 class="font-display text-lg font-bold text-[#1e1e1c]">Keranjang Belanja</h3>
                <p id="navbar-cart-subtitle" class="text-[11px] text-[#8c867c] mt-0.5">0 produk · 0 botol</p>
            </div>
            <button type="button" onclick="closeAllUserModals()" class="text-[#7c766d] hover:text-[#1e1e1c] text-xl leading-none cursor-pointer px-1">&times;</button>
        </div>

        <div id="navbar-cart-items-body" class="mt-4 space-y-2.5 max-h-[290px] overflow-y-auto">
            <!-- Populated dynamically from localStorage typ_herbal_cart -->
        </div>

        <div class="mt-4 pt-3.5 border-t border-[#ece6da] flex items-center justify-between gap-3">
            <div>
                <span class="block text-[10.5px] text-[#8c867c]">Total</span>
                <span id="navbar-cart-total-price" class="font-bold text-sm text-[#1e1e1c]">Rp 0</span>
            </div>
            <a
                href="{{ route('orders') }}"
                id="navbar-cart-lanjut-order-btn"
                class="px-5 py-2.5 rounded-full bg-[#2b6346] hover:bg-[#23523a] text-white font-semibold transition inline-flex items-center gap-2 cursor-pointer"
            >
                <span>Lanjut Order</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>
</div>

<script>
    const NAVBAR_ASSET_BASE = "{{ asset('image') }}/";

    function getNavbarCart() {
        try {
            return JSON.parse(localStorage.getItem('typ_herbal_cart') || '[]');
        } catch (e) {
            return [];
        }
    }

    function saveNavbarCart(cart) {
        localStorage.setItem('typ_herbal_cart', JSON.stringify(cart));
        refreshNavbarCartUI();
        window.dispatchEvent(new CustomEvent('typ-cart-updated'));
    }

    function formatNavbarRp(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function refreshNavbarCartUI() {
        const cart = getNavbarCart();
        const totalQty = cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
        const totalPrice = cart.reduce((sum, item) => sum + (Number(item.qty || 0) * Number(item.price_num || 0)), 0);

        const badge = document.getElementById('navbar-cart-count-badge');
        if (badge) {
            if (totalQty > 0) {
                badge.textContent = String(totalQty);
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        const subEl = document.getElementById('navbar-cart-subtitle');
        if (subEl) {
            subEl.textContent = `${cart.length} produk · ${totalQty} botol`;
        }

        const totalEl = document.getElementById('navbar-cart-total-price');
        if (totalEl) {
            totalEl.textContent = formatNavbarRp(totalPrice);
        }

        const bodyEl = document.getElementById('navbar-cart-items-body');
        if (!bodyEl) return;

        if (cart.length === 0) {
            bodyEl.innerHTML = `
                <div class="py-7 text-center text-xs text-[#8c867c]">
                    Keranjang belanja masih kosong.<br>
                    Tambahkan racikan jamu dari halaman Produk.
                </div>
            `;
            return;
        }

        bodyEl.innerHTML = cart.map((item, idx) => {
            const lineTotal = Number(item.qty) * Number(item.price_num);
            return `
                <div class="flex items-center justify-between gap-3 bg-white border border-[#e6e0d4] rounded-xl p-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img
                            src="${NAVBAR_ASSET_BASE + (item.image || '2.jpeg')}"
                            alt="${item.name}"
                            class="w-11 h-11 rounded-lg object-cover ${item.position || 'object-center'} shrink-0 border border-[#ece6da]"
                        >
                        <div class="min-w-0">
                            <p class="font-bold text-[#1e1e1c] truncate">${item.name}</p>
                            <p class="text-[11px] text-[#8c867c]">${item.volume || '250 ml'} · ${formatNavbarRp(item.price_num)}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="inline-flex items-center bg-[#f5f3ee] border border-[#e6e2d8] rounded-lg px-1.5 py-1 gap-2">
                            <button
                                type="button"
                                onclick="updateNavbarCartQty(${idx}, -1)"
                                aria-label="Kurangi item"
                                class="w-5 h-5 rounded hover:bg-white font-bold text-[#3b3935] flex items-center justify-center transition cursor-pointer"
                            >&minus;</button>
                            <span class="font-bold text-[#1e1e1c] min-w-[18px] text-center">${item.qty}</span>
                            <button
                                type="button"
                                onclick="updateNavbarCartQty(${idx}, 1)"
                                aria-label="Tambah item"
                                class="w-5 h-5 rounded hover:bg-white font-bold text-[#3b3935] flex items-center justify-center transition cursor-pointer"
                            >+</button>
                        </div>
                        <span class="font-bold text-[#24583c] min-w-[68px] text-right">${formatNavbarRp(lineTotal)}</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    function updateNavbarCartQty(index, delta) {
        const cart = getNavbarCart();
        if (!cart[index]) return;
        cart[index].qty = Number(cart[index].qty) + delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        saveNavbarCart(cart);
    }

    function toggleUserProfileDropdown(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('user-profile-menu');
        const chevron = document.getElementById('user-profile-chevron');
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        } else {
            menu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    }

    function closeUserProfileDropdown() {
        const menu = document.getElementById('user-profile-menu');
        const chevron = document.getElementById('user-profile-chevron');
        if (menu && !menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
        }
        if (chevron) {
            chevron.classList.remove('rotate-180');
        }
    }

    function openUserModal(type) {
        closeUserProfileDropdown();
        closeAllUserModals();
        if (type === 'cart') {
            refreshNavbarCartUI();
        }
        const modal = document.getElementById(`user-modal-${type}`);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAllUserModals() {
        ['profile', 'cart'].forEach(type => {
            const modal = document.getElementById(`user-modal-${type}`);
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    }

    function saveUserProfileModal(event) {
        event.preventDefault();
        const newName = document.getElementById('modal-profile-name').value.trim() || 'Rinaldi Mulya Putra';
        const newEmail = document.getElementById('modal-profile-email').value.trim() || 'rinaldi@gmail.com';
        const shortName = newName.split(/\s+/)[0] || 'Rinaldi';

        const navShort = document.getElementById('nav-user-short-name');
        if (navShort) navShort.textContent = shortName;

        const dropFull = document.getElementById('dropdown-user-fullname');
        if (dropFull) dropFull.textContent = newName;

        const dropEmail = document.getElementById('dropdown-user-email');
        if (dropEmail) dropEmail.textContent = newEmail;

        closeAllUserModals();
    }

    document.addEventListener('DOMContentLoaded', function () {
        refreshNavbarCartUI();
    });

    document.addEventListener('click', function () {
        closeUserProfileDropdown();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeUserProfileDropdown();
            closeAllUserModals();
        }
    });
</script>
