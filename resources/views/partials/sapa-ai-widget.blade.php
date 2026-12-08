@php
    $sapaUser = session('auth_user');
    $sapaFullName = $sapaUser['name'] ?? 'Rinaldi Mulya Putra';
    $sapaShortName = explode(' ', trim($sapaFullName))[0] ?: 'Rinaldi';
@endphp

<style>
    /* ===================================================================== */
    /* SMOOTH ANIMATIONS UNTUK SAPA AI CHATBOT                               */
    /* ===================================================================== */
    @keyframes sapaBackdropIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes sapaBackdropOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
    @keyframes sapaModalPopIn {
        0% {
            opacity: 0;
            transform: translateY(18px) scale(0.94);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @keyframes sapaModalPopOut {
        0% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        100% {
            opacity: 0;
            transform: translateY(14px) scale(0.95);
        }
    }
    @keyframes sapaPanelSlideUp {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.92);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @keyframes sapaPanelSlideDown {
        0% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        100% {
            opacity: 0;
            transform: translateY(24px) scale(0.94);
        }
    }
    @keyframes sapaViewFadeSlide {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes sapaCardStagger {
        0% {
            opacity: 0;
            transform: translateY(12px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @keyframes sapaMsgSlideIn {
        0% {
            opacity: 0;
            transform: translateY(10px) scale(0.97);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @keyframes sapaIconPop {
        0% {
            transform: scale(0.55);
            opacity: 0.4;
        }
        65% {
            transform: scale(1.2);
            opacity: 1;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    @keyframes sapaTypingWave {
        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.45;
        }
        30% {
            transform: translateY(-4px);
            opacity: 1;
        }
    }
    @keyframes sapaPulseRing {
        0% {
            transform: scale(1);
            opacity: 0.45;
        }
        70% {
            transform: scale(1.38);
            opacity: 0;
        }
        100% {
            transform: scale(1.38);
            opacity: 0;
        }
    }

    .sapa-backdrop-in {
        animation: sapaBackdropIn 260ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .sapa-backdrop-out {
        animation: sapaBackdropOut 220ms cubic-bezier(0.4, 0, 1, 1) forwards;
    }
    .sapa-modal-in {
        animation: sapaModalPopIn 340ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .sapa-modal-out {
        animation: sapaModalPopOut 210ms cubic-bezier(0.4, 0, 1, 1) forwards;
    }
    .sapa-panel-in {
        transform-origin: bottom right;
        animation: sapaPanelSlideUp 360ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .sapa-panel-out {
        transform-origin: bottom right;
        animation: sapaPanelSlideDown 220ms cubic-bezier(0.4, 0, 1, 1) forwards;
    }
    .sapa-view-enter {
        animation: sapaViewFadeSlide 280ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .sapa-card-stagger {
        opacity: 0;
        animation: sapaCardStagger 340ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .sapa-msg-in {
        animation: sapaMsgSlideIn 280ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .sapa-icon-pop {
        display: inline-block;
        animation: sapaIconPop 260ms cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }
    .sapa-typing-dot {
        animation: sapaTypingWave 1.1s infinite ease-in-out;
    }
    .sapa-pulse-ring {
        animation: sapaPulseRing 2.6s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    }
    .sapa-chip-smooth {
        transition: background-color 220ms cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 220ms cubic-bezier(0.22, 1, 0.36, 1),
                    color 220ms cubic-bezier(0.22, 1, 0.36, 1),
                    transform 160ms cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 220ms ease;
    }
    .sapa-chip-smooth:active {
        transform: scale(0.982);
    }
    .sapa-btn-smooth {
        transition: background-color 220ms ease,
                    border-color 220ms ease,
                    transform 200ms cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 220ms ease;
    }
    .sapa-btn-smooth:hover {
        transform: translateY(-1px);
    }
    .sapa-btn-smooth:active {
        transform: translateY(0) scale(0.985);
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    @media (prefers-reduced-motion: reduce) {
        .sapa-backdrop-in, .sapa-backdrop-out,
        .sapa-modal-in, .sapa-modal-out,
        .sapa-panel-in, .sapa-panel-out,
        .sapa-view-enter, .sapa-card-stagger,
        .sapa-msg-in, .sapa-icon-pop,
        .sapa-typing-dot, .sapa-pulse-ring {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>

<!-- ======================================================================= -->
<!-- POP-UP DESAIN 1: SAPA · ASISTEN JAMU (Muncul saat tombol AI diklik)     -->
<!-- ======================================================================= -->
<div
    id="sapa-welcome-modal"
    onclick="if(event.target === this) closeSapaWelcomeModal()"
    class="fixed inset-0 z-50 bg-black/35 backdrop-blur-[2px] hidden items-center justify-center p-4"
>
    <div id="sapa-welcome-card" class="bg-white rounded-[28px] border border-[#ebe6dc] w-full max-w-[435px] p-7 sm:p-8 shadow-[0_24px_60px_rgba(20,61,35,0.18)]">
        <!-- Top Row: SAPA · ASISTEN JAMU + Close X -->
        <div class="flex items-center justify-between gap-3">
            <div class="inline-flex items-center gap-2 text-[10.5px] font-bold uppercase tracking-[0.08em] text-[#24583c]">
                <svg class="w-4 h-4 text-[#2b6346]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    <line x1="9" y1="9" x2="15" y2="9"></line>
                    <line x1="9" y1="13" x2="13" y2="13"></line>
                </svg>
                <span>SAPA &middot; ASISTEN JAMU</span>
            </div>

            <button
                type="button"
                onclick="closeSapaWelcomeModal()"
                aria-label="Tutup pop up Sapa"
                class="w-7 h-7 rounded-full hover:bg-[#f2efe8] text-[#6d685f] hover:text-[#1e1e1c] flex items-center justify-center transition-all duration-200 hover:rotate-90 cursor-pointer"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Headline -->
        <h2 class="font-display text-[28px] sm:text-[31px] font-bold text-[#1e4631] leading-[1.16] tracking-tight mt-4">
            Temukan jamu untuk<br>ritual baikmu.
        </h2>

        <!-- Subtitle -->
        <p class="text-[12.5px] sm:text-[13px] text-[#6d685f] leading-relaxed mt-3">
            Halo, {{ $sapaShortName }}! Sudah tahu jamu yang ingin dipesan, atau ingin saya bantu memilih?
        </p>

        <!-- Action Choices -->
        <div class="mt-6 space-y-2.5">
            <button
                type="button"
                onclick="openSapaChatbotFromWelcome()"
                class="sapa-btn-smooth w-full bg-[#2b6346] hover:bg-[#225038] text-white font-semibold text-xs py-3.5 px-6 rounded-full cursor-pointer shadow-xs hover:shadow-md"
            >
                Bantu pilihkan jamu
            </button>

            <a
                href="{{ route('products') }}"
                class="sapa-btn-smooth block w-full text-center bg-white border border-[#ded8cc] hover:border-[#2b6346] text-[#1e1e1c] font-semibold text-xs py-3.5 px-6 rounded-full"
            >
                Saya sudah tahu pilihannya
            </a>

            <button
                type="button"
                onclick="closeSapaWelcomeModal()"
                class="w-full text-left pl-1 pt-1.5 text-[11.5px] text-[#7c766d] hover:text-[#1e1e1c] transition-colors duration-200 cursor-pointer"
            >
                Nanti saja, saya mau lihat-lihat dulu
            </button>
        </div>

        <!-- Footnote -->
        <p class="mt-5 pt-3.5 border-t border-[#efebe2] text-[10.5px] text-[#8c867c]">
            Bisa dibuka lagi lewat ikon chat di kanan bawah.
        </p>
    </div>
</div>

<!-- ======================================================================= -->
<!-- WIDGET DESAIN 2: CHATBOT SAPA (PERCAPAKAN TERPANDU + REAL CHAT AI)      -->
<!-- ======================================================================= -->
<div
    id="sapa-chatbot-panel"
    class="fixed bottom-4 right-4 sm:bottom-5 sm:right-6 z-50 w-[calc(100vw-2rem)] sm:w-[400px] bg-white rounded-[26px] border border-[#e0eae2] shadow-[0_22px_55px_rgba(20,61,35,0.20)] overflow-hidden hidden flex-col max-h-[85dvh]"
>
    <!-- Header Bar -->
    <div class="bg-[#ebf1ed] px-5 py-3.5 flex items-center justify-between gap-2 border-b border-[#dde7e0] shrink-0">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="relative flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-[#1e4631]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    <line x1="9" y1="9" x2="15" y2="9"></line>
                    <line x1="9" y1="13" x2="13" y2="13"></line>
                </svg>
                <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-[#22c55e] ring-2 ring-[#ebf1ed]"></span>
            </div>
            <div class="min-w-0">
                <h3 class="font-display text-[19px] font-bold text-[#1e4631] leading-none">Sapa</h3>
                <p id="sapa-header-subtitle" class="text-[10.5px] text-[#55695d] mt-1 truncate transition-opacity duration-200">
                    Asisten pilihan jamu &middot; Percakapan terpandu
                </p>
            </div>
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
            <!-- Mode Switcher Pill (Terpandu <-> Real Chat AI) -->
            <div class="relative inline-flex bg-white/85 border border-[#d6e2d9] rounded-full p-0.5 text-[10.5px] font-semibold">
                <button
                    type="button"
                    id="sapa-tab-guided"
                    onclick="switchSapaMode('guided')"
                    class="px-2.5 py-1 rounded-full bg-[#2b6346] text-white transition-all duration-200 cursor-pointer"
                >
                    Terpandu
                </button>
                <button
                    type="button"
                    id="sapa-tab-chat"
                    onclick="switchSapaMode('chat')"
                    class="px-2.5 py-1 rounded-full text-[#4a6453] hover:text-[#1e4631] transition-all duration-200 cursor-pointer"
                >
                    Real Chat
                </button>
            </div>

            <!-- Minimize Button -->
            <button
                type="button"
                onclick="closeSapaChatbotPanel()"
                aria-label="Tutup asisten Sapa"
                class="w-7 h-7 rounded-full hover:bg-white/75 text-[#4a6453] hover:text-[#1e4631] flex items-center justify-center transition-all duration-200 active:scale-90 cursor-pointer"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
                    <line x1="6" y1="12" x2="18" y2="12"></line>
                </svg>
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- BODY MODE 1: PERCAKAPAN TERPANDU (SESUAI DESAIN 2)                  -->
    <!-- =================================================================== -->
    <div id="sapa-guided-container" class="flex-1 overflow-y-auto px-5 py-4 scroll-smooth">
        <!-- Step 01 / 02: Kenali Kebutuhanmu -->
        <div id="sapa-guided-step-1" class="sapa-view-enter">
            <p class="text-[10px] font-bold uppercase tracking-[0.08em] text-[#24583c]">
                01 / 02 KENALI KEBUTUHANMU
            </p>

            <!-- Soft Green Prompt Card -->
            <div class="mt-2.5 bg-[#ebf1ed] rounded-2xl p-4">
                <h4 class="font-display text-[17.5px] font-bold text-[#1e4631] leading-snug">
                    Apa yang sedang kamu rasakan?
                </h4>
                <p class="text-[11.5px] text-[#55695d] mt-1 leading-relaxed">
                    Pilih satu atau beberapa yang sesuai. Kamu bisa mengubah pilihan sebelum melanjutkan.
                </p>
            </div>

            <!-- Multi-Select Condition Chips -->
            <p class="text-[11.5px] font-bold text-[#1e1e1c] mt-4 mb-2.5">
                Kondisi dan kebutuhan hari ini
            </p>

            <div id="sapa-condition-chips" class="space-y-2">
                <!-- Rendered by JS -->
            </div>

            <p class="text-[10.5px] text-[#8c867c] mt-2.5">
                Ketuk lagi untuk membatalkan pilihan.
            </p>

            <!-- Primary CTA: Lihat rekomendasi saya -->
            <button
                type="button"
                id="sapa-lihat-rekomendasi-btn"
                onclick="submitGuidedRecommendations()"
                class="sapa-btn-smooth mt-3.5 w-full bg-[#2b6346] hover:bg-[#225038] text-white font-semibold text-xs py-3.5 px-5 rounded-full cursor-pointer shadow-xs hover:shadow-md flex items-center justify-center gap-2"
            >
                <span>Lihat rekomendasi saya</span>
            </button>

            <!-- Quick bridge to Real Chat -->
            <button
                type="button"
                onclick="switchSapaMode('chat')"
                class="mt-2.5 w-full text-center text-[11px] font-semibold text-[#2b6346] hover:text-[#1e4631] hover:underline py-1 transition-colors duration-200 cursor-pointer"
            >
                Atau ketik pertanyaan langsung di Real Chat AI &rarr;
            </button>
        </div>

        <!-- Step 02 / 02: Rekomendasi Jamu Untukmu -->
        <div id="sapa-guided-step-2" class="hidden">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.08em] text-[#24583c]">
                    02 / 02 REKOMENDASI UNTUKMU
                </p>
                <button
                    type="button"
                    onclick="backToGuidedStep1()"
                    class="text-[11px] font-semibold text-[#2b6346] hover:underline transition-colors cursor-pointer"
                >
                    &larr; Ubah pilihan
                </button>
            </div>

            <div id="sapa-guided-selected-summary" class="mt-2.5 bg-[#ebf1ed] rounded-2xl p-3.5 text-[11.5px] text-[#24583c] leading-relaxed">
                <!-- Populated by JS -->
            </div>

            <div id="sapa-guided-results" class="mt-3 space-y-2.5">
                <!-- Recommendation Cards Populated by JS -->
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2">
                <button
                    type="button"
                    onclick="backToGuidedStep1()"
                    class="sapa-btn-smooth bg-[#f2efe8] hover:bg-[#e7e2d8] text-[#1e1e1c] font-semibold text-[11.5px] py-2.5 px-3 rounded-full cursor-pointer"
                >
                    Pilih ulang
                </button>
                <button
                    type="button"
                    onclick="continueInRealChatFromGuided()"
                    class="sapa-btn-smooth bg-[#2b6346] hover:bg-[#225038] text-white font-semibold text-[11.5px] py-2.5 px-3 rounded-full cursor-pointer"
                >
                    Tanya lanjut di Chat
                </button>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- BODY MODE 2: REAL CHAT AI (PERCAKAPAN BEBAS SEPERTI CHATBOT AI)     -->
    <!-- =================================================================== -->
    <div id="sapa-realchat-container" class="hidden flex-1 flex flex-col min-h-0">
        <!-- Scrollable Chat Messages -->
        <div id="sapa-chat-messages" class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-[#faf9f6] min-h-[260px] max-h-[410px] scroll-smooth">
            <!-- Messages populated by JS -->
        </div>

        <!-- Quick Prompts Row -->
        <div class="px-4 py-2 bg-white border-t border-[#efebe2] flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            <button
                type="button"
                onclick="sendQuickChatPrompt('Jamu apa yang cocok untuk badan lelah?')"
                class="sapa-btn-smooth shrink-0 bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1f5135] text-[10.5px] font-semibold px-3 py-1.5 rounded-full cursor-pointer"
            >
                Badan lelah
            </button>
            <button
                type="button"
                onclick="sendQuickChatPrompt('Apakah aman untuk penderita maag?')"
                class="sapa-btn-smooth shrink-0 bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1f5135] text-[10.5px] font-semibold px-3 py-1.5 rounded-full cursor-pointer"
            >
                Aman untuk maag?
            </button>
            <button
                type="button"
                onclick="sendQuickChatPrompt('Lihat daftar harga semua varian jamu')"
                class="sapa-btn-smooth shrink-0 bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1f5135] text-[10.5px] font-semibold px-3 py-1.5 rounded-full cursor-pointer"
            >
                Daftar harga
            </button>
            <button
                type="button"
                onclick="sendQuickChatPrompt('Bagaimana cara simpan dan suhunya?')"
                class="sapa-btn-smooth shrink-0 bg-[#eef3ef] hover:bg-[#dfe9e1] text-[#1f5135] text-[10.5px] font-semibold px-3 py-1.5 rounded-full cursor-pointer"
            >
                Cara simpan
            </button>
        </div>

        <!-- Real Chat Input Form -->
        <form onsubmit="handleSendRealChat(event)" class="px-3.5 py-2.5 bg-white border-t border-[#efebe2] flex items-center gap-2">
            <input
                type="text"
                id="sapa-chat-input"
                placeholder="Tanya Sapa soal jamu, bahan, alergi..."
                autocomplete="off"
                class="flex-1 bg-[#f5f3ee] border border-[#e6e2d8] focus:border-[#2b6346] focus:bg-white rounded-full px-4 py-2 text-xs text-[#1e1e1c] focus:outline-none transition-all duration-200"
            >
            <button
                type="submit"
                id="sapa-chat-send-btn"
                aria-label="Kirim pesan"
                class="sapa-btn-smooth w-9 h-9 rounded-full bg-[#2b6346] hover:bg-[#225038] text-white flex items-center justify-center shrink-0 cursor-pointer shadow-xs"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
            </button>
        </form>
    </div>

    <!-- Disclaimer Footer -->
    <div class="px-5 py-2.5 bg-white border-t border-[#efebe2] text-[10px] text-[#8c867c] leading-snug shrink-0">
        Saran eksplorasi jamu, bukan diagnosis medis. Jika keluhan menetap, konsultasikan ke tenaga kesehatan.
    </div>
</div>

<script>
    (function initSapaAiAssistant() {
        const SAPA_ASSET_BASE = "{{ asset('image') }}/";
        const SAPA_PRODUCTS_BASE = "{{ route('products') }}";
        const SAPA_CHATBOT_API = "{{ route('chatbot.konsultasi') }}";
        const SAPA_CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const SAPA_USER_SHORT = @json($sapaShortName);

        const GUIDED_OPTIONS = [
            { id: 'lelah', label: 'Badan terasa lelah', query: 'badan terasa lelah dan pegal linu butuh stamina' },
            { id: 'hangat', label: 'Ingin tubuh terasa hangat', query: 'ingin tubuh terasa hangat rempah dan jaga imunitas' },
            { id: 'segar', label: 'Ingin minuman yang segar', query: 'ingin minuman herbal yang segar tenggorokan dan detox' },
            { id: 'pencernaan', label: 'Pencernaan / lambung kurang nyaman', query: 'lambung dan pencernaan kurang nyaman' },
            { id: 'imunitas', label: 'Jaga imunitas & detoks harian', query: 'daily detox antioksidan dan imunitas harian' },
        ];

        let selectedConditionIds = ['lelah', 'hangat'];
        let currentSapaMode = 'guided';
        let lastToggledChipId = null;
        let renderedMessageCount = 0;
        let welcomeHideTimer = null;
        let panelHideTimer = null;

        let chatHistory = [
            {
                role: 'assistant',
                text: `Halo, ${SAPA_USER_SHORT}! Saya **Sapa**, asisten herbal AI TYP Herbal Drink. Kamu bisa tanya bebas tentang keluhan tubuh, komposisi jamu, takaran saji, alergen/maag, atau harga produk kami.`,
                recommendations: []
            }
        ];
        let isTypingReply = false;

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function formatAiMarkdown(text) {
            const safe = escapeHtml(text);
            return safe
                .replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-[#143d23]">$1</strong>')
                .replace(/\n/g, '<br>');
        }

        function triggerReAnimation(el, className) {
            if (!el) return;
            el.classList.remove(className);
            void el.offsetWidth;
            el.classList.add(className);
        }

        function renderConditionChips() {
            const container = document.getElementById('sapa-condition-chips');
            if (!container) return;

            container.innerHTML = GUIDED_OPTIONS.map(opt => {
                const isSelected = selectedConditionIds.includes(opt.id);
                const animClass = (lastToggledChipId === opt.id) ? 'sapa-icon-pop' : '';
                if (isSelected) {
                    return `
                        <button
                            type="button"
                            onclick="toggleSapaCondition('${opt.id}')"
                            class="sapa-chip-smooth w-full bg-[#2b6346] hover:bg-[#24533a] text-white font-semibold text-xs px-4 py-3 rounded-2xl text-left flex items-center gap-2.5 shadow-2xs cursor-pointer"
                        >
                            <span class="font-bold ${animClass}">&#10003;</span>
                            <span>${opt.label}</span>
                        </button>
                    `;
                }
                return `
                    <button
                        type="button"
                        onclick="toggleSapaCondition('${opt.id}')"
                        class="sapa-chip-smooth w-full bg-[#faf8f4] hover:bg-[#eef3ef] border border-[#e6e2d8] hover:border-[#c9d9cd] text-[#1e1e1c] font-medium text-xs px-4 py-3 rounded-2xl text-left flex items-center gap-2.5 cursor-pointer"
                    >
                        <span class="text-[#55695d] font-bold ${animClass}">+</span>
                        <span>${opt.label}</span>
                    </button>
                `;
            }).join('');
        }

        window.toggleSapaCondition = function (id) {
            lastToggledChipId = id;
            if (selectedConditionIds.includes(id)) {
                selectedConditionIds = selectedConditionIds.filter(item => item !== id);
            } else {
                selectedConditionIds.push(id);
            }
            renderConditionChips();
        };

        window.openSapaWelcomeModal = function () {
            closeSapaChatbotPanel();
            const modal = document.getElementById('sapa-welcome-modal');
            const card = document.getElementById('sapa-welcome-card');
            if (!modal || !card) return;

            if (welcomeHideTimer) {
                clearTimeout(welcomeHideTimer);
                welcomeHideTimer = null;
            }

            modal.classList.remove('hidden', 'sapa-backdrop-out');
            modal.classList.add('flex', 'sapa-backdrop-in');
            card.classList.remove('sapa-modal-out');
            triggerReAnimation(card, 'sapa-modal-in');
        };

        window.closeSapaWelcomeModal = function (onClosed) {
            const modal = document.getElementById('sapa-welcome-modal');
            const card = document.getElementById('sapa-welcome-card');
            if (!modal || modal.classList.contains('hidden')) {
                if (typeof onClosed === 'function') onClosed();
                return;
            }

            if (welcomeHideTimer) clearTimeout(welcomeHideTimer);
            modal.classList.remove('sapa-backdrop-in');
            modal.classList.add('sapa-backdrop-out');
            if (card) {
                card.classList.remove('sapa-modal-in');
                card.classList.add('sapa-modal-out');
            }

            welcomeHideTimer = setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex', 'sapa-backdrop-out');
                if (card) card.classList.remove('sapa-modal-out');
                welcomeHideTimer = null;
                if (typeof onClosed === 'function') onClosed();
            }, 210);
        };

        window.openSapaChatbotFromWelcome = function () {
            closeSapaWelcomeModal(function () {
                lastToggledChipId = null;
                renderConditionChips();
                switchSapaMode('guided');
                backToGuidedStep1();

                const panel = document.getElementById('sapa-chatbot-panel');
                if (!panel) return;

                if (panelHideTimer) {
                    clearTimeout(panelHideTimer);
                    panelHideTimer = null;
                }

                panel.classList.remove('hidden', 'sapa-panel-out');
                panel.classList.add('flex');
                triggerReAnimation(panel, 'sapa-panel-in');
            });
        };

        window.closeSapaChatbotPanel = function () {
            const panel = document.getElementById('sapa-chatbot-panel');
            if (!panel || panel.classList.contains('hidden')) return;

            if (panelHideTimer) clearTimeout(panelHideTimer);
            panel.classList.remove('sapa-panel-in');
            panel.classList.add('sapa-panel-out');

            panelHideTimer = setTimeout(() => {
                panel.classList.add('hidden');
                panel.classList.remove('flex', 'sapa-panel-out');
                panelHideTimer = null;
            }, 220);
        };

        window.switchSapaMode = function (mode) {
            currentSapaMode = mode;
            const guidedEl = document.getElementById('sapa-guided-container');
            const chatEl = document.getElementById('sapa-realchat-container');
            const tabGuided = document.getElementById('sapa-tab-guided');
            const tabChat = document.getElementById('sapa-tab-chat');
            const subEl = document.getElementById('sapa-header-subtitle');

            if (mode === 'chat') {
                guidedEl.classList.add('hidden');
                chatEl.classList.remove('hidden');
                triggerReAnimation(chatEl, 'sapa-view-enter');

                tabChat.className = 'px-2.5 py-1 rounded-full bg-[#2b6346] text-white transition-all duration-200 shadow-2xs cursor-pointer';
                tabGuided.className = 'px-2.5 py-1 rounded-full text-[#4a6453] hover:text-[#1e4631] transition-all duration-200 cursor-pointer';
                if (subEl) subEl.textContent = 'Asisten herbal AI · Real chat aktif';
                renderedMessageCount = 0;
                renderChatMessages();
                setTimeout(() => document.getElementById('sapa-chat-input')?.focus(), 180);
            } else {
                chatEl.classList.add('hidden');
                guidedEl.classList.remove('hidden');
                triggerReAnimation(guidedEl, 'sapa-view-enter');

                tabGuided.className = 'px-2.5 py-1 rounded-full bg-[#2b6346] text-white transition-all duration-200 shadow-2xs cursor-pointer';
                tabChat.className = 'px-2.5 py-1 rounded-full text-[#4a6453] hover:text-[#1e4631] transition-all duration-200 cursor-pointer';
                if (subEl) subEl.textContent = 'Asisten pilihan jamu · Percakapan terpandu';
                renderConditionChips();
            }
        };

        window.backToGuidedStep1 = function () {
            const step2 = document.getElementById('sapa-guided-step-2');
            const step1 = document.getElementById('sapa-guided-step-1');
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
            triggerReAnimation(step1, 'sapa-view-enter');
        };

        window.submitGuidedRecommendations = async function () {
            if (selectedConditionIds.length === 0) {
                selectedConditionIds = ['segar'];
                renderConditionChips();
            }

            const chosen = GUIDED_OPTIONS.filter(o => selectedConditionIds.includes(o.id));
            const labelsStr = chosen.map(o => o.label).join(', ');
            const queryPrompt = chosen.map(o => o.query).join(' dan ');

            const btn = document.getElementById('sapa-lihat-rekomendasi-btn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `
                <span class="inline-flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                    <span>Menyiapkan racikan terbaik...</span>
                </span>
            `;

            let recs = [];
            let aiSummary = '';

            try {
                const res = await fetch(SAPA_CHATBOT_API, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': SAPA_CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ keluhan: queryPrompt })
                });
                const data = await res.json();
                recs = Array.isArray(data.recommendations) ? data.recommendations : [];
                aiSummary = data.jawaban || '';
            } catch (e) {
                recs = [];
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }

            if (recs.length === 0) {
                recs = [
                    {
                        slug: 'beras-kencur',
                        name: 'Beras Kencur Creamy',
                        volume: '250 ml',
                        price: 16000,
                        image: '3.jpeg',
                        manfaat: 'Memulihkan stamina dan meredakan badan lelah.',
                        alergen: 'Perhatikan asupan gula harian.'
                    },
                    {
                        slug: 'temulawak-honey',
                        name: 'Temulawak Honey',
                        volume: '500 ml',
                        price: 25000,
                        image: '1.jpeg',
                        manfaat: 'Menghangatkan tubuh, menjaga imunitas & lambung.',
                        alergen: 'Mengandung madu alami.'
                    }
                ];
            }

            document.getElementById('sapa-guided-selected-summary').innerHTML = `
                <p class="font-bold text-[#143d23]">Pilihan kondisi kamu:</p>
                <p class="mt-0.5">${escapeHtml(labelsStr)}</p>
            `;

            document.getElementById('sapa-guided-results').innerHTML = recs.map((item, idx) => `
                <div style="animation-delay: ${idx * 85}ms" class="sapa-card-stagger bg-[#faf8f4] border border-[#e6e2d8] hover:border-[#2b6346]/60 rounded-2xl p-3.5 flex items-start gap-3 transition-colors duration-200">
                    <img
                        src="${SAPA_ASSET_BASE + (item.image || '2.jpeg')}"
                        alt="${escapeHtml(item.name)}"
                        class="w-14 h-14 rounded-xl object-cover shrink-0 border border-[#e6e2d8]"
                    >
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h5 class="text-xs font-bold text-[#1e1e1c] leading-snug">${escapeHtml(item.name)}</h5>
                            <span class="text-[11px] font-bold text-[#24583c] shrink-0">Rp ${Number(item.price || 15000).toLocaleString('id-ID')}</span>
                        </div>
                        <p class="text-[11px] text-[#6d685f] mt-1 leading-relaxed">${escapeHtml(item.manfaat)}</p>
                        <p class="text-[10px] text-[#9a5018] mt-1">Catatan: ${escapeHtml(item.alergen)}</p>
                        <a
                            href="${SAPA_PRODUCTS_BASE}?item=${encodeURIComponent(item.slug)}"
                            class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-[#2b6346] hover:underline"
                        >
                            <span>Lihat Isi &amp; Order</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            `).join('') + (aiSummary ? `
                <div style="animation-delay: ${recs.length * 85}ms" class="sapa-card-stagger bg-white border border-[#e6e2d8] rounded-2xl p-3 text-[11px] text-[#4a4843] leading-relaxed">
                    ${formatAiMarkdown(aiSummary)}
                </div>
            ` : '');

            const step1 = document.getElementById('sapa-guided-step-1');
            const step2 = document.getElementById('sapa-guided-step-2');
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
            triggerReAnimation(step2, 'sapa-view-enter');
        };

        window.continueInRealChatFromGuided = function () {
            const chosen = GUIDED_OPTIONS.filter(o => selectedConditionIds.includes(o.id));
            const labelsStr = chosen.map(o => o.label).join(', ');
            switchSapaMode('chat');
            if (labelsStr) {
                setTimeout(() => {
                    sendChatMessageToBackend(`Saya memilih kondisi: ${labelsStr}. Bisa jelaskan cara minum dan pantangannya?`);
                }, 150);
            }
        };

        function renderChatMessages() {
            const box = document.getElementById('sapa-chat-messages');
            if (!box) return;

            const bubblesHtml = chatHistory.map((msg, idx) => {
                const isNew = idx >= renderedMessageCount;
                const msgAnim = isNew ? 'sapa-msg-in' : '';

                if (msg.role === 'user') {
                    return `
                        <div class="flex justify-end ${msgAnim}">
                            <div class="max-w-[82%] bg-[#2b6346] text-white text-xs leading-relaxed px-3.5 py-2.5 rounded-2xl rounded-br-sm shadow-2xs">
                                ${escapeHtml(msg.text)}
                            </div>
                        </div>
                    `;
                }

                const recsHtml = (Array.isArray(msg.recommendations) && msg.recommendations.length > 0)
                    ? `<div class="mt-2.5 space-y-1.5">
                        ${msg.recommendations.map((rec, rIdx) => `
                            <a href="${SAPA_PRODUCTS_BASE}?item=${encodeURIComponent(rec.slug)}" style="animation-delay: ${rIdx * 70}ms" class="sapa-card-stagger flex items-center gap-2.5 bg-[#f5f3ee] hover:bg-[#ebf1ed] border border-[#e6e2d8] hover:border-[#2b6346]/50 rounded-xl p-2 transition-colors duration-200">
                                <img src="${SAPA_ASSET_BASE + (rec.image || '2.jpeg')}" alt="${escapeHtml(rec.name)}" class="w-9 h-9 rounded-lg object-cover shrink-0">
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-bold text-[#143d23] truncate">${escapeHtml(rec.name)}</p>
                                    <p class="text-[10px] text-[#6d685f]">${escapeHtml(rec.volume)} &middot; Rp ${Number(rec.price || 15000).toLocaleString('id-ID')}</p>
                                </div>
                                <span class="text-[10.5px] font-bold text-[#2b6346] shrink-0">&rarr;</span>
                            </a>
                        `).join('')}
                    </div>`
                    : '';

                return `
                    <div class="flex justify-start ${msgAnim}">
                        <div class="max-w-[88%] bg-white border border-[#e6e2d8] text-[#1e1e1c] text-xs leading-relaxed px-3.5 py-2.5 rounded-2xl rounded-bl-sm shadow-2xs">
                            <div>${formatAiMarkdown(msg.text)}</div>
                            ${recsHtml}
                        </div>
                    </div>
                `;
            }).join('');

            renderedMessageCount = chatHistory.length;

            const typingHtml = isTypingReply
                ? `
                    <div class="flex justify-start sapa-msg-in">
                        <div class="bg-white border border-[#e6e2d8] text-[#6d685f] text-[11px] px-3.5 py-2.5 rounded-2xl rounded-bl-sm inline-flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2b6346] sapa-typing-dot"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2b6346] sapa-typing-dot" style="animation-delay: 0.16s"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2b6346] sapa-typing-dot" style="animation-delay: 0.32s"></span>
                            <span class="ml-1 font-medium text-[#4a6453]">Sapa sedang mengetik...</span>
                        </div>
                    </div>
                `
                : '';

            box.innerHTML = bubblesHtml + typingHtml;
            box.scrollTo({ top: box.scrollHeight, behavior: 'smooth' });
        }

        async function sendChatMessageToBackend(userText) {
            const cleanText = String(userText || '').trim();
            if (!cleanText || isTypingReply) return;

            const recentHistory = chatHistory.slice(-8).map(m => ({
                role: m.role,
                text: m.text
            }));

            chatHistory.push({
                role: 'user',
                text: cleanText,
                recommendations: []
            });
            isTypingReply = true;
            renderChatMessages();

            try {
                const res = await fetch(SAPA_CHATBOT_API, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': SAPA_CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        keluhan: cleanText,
                        history: recentHistory
                    })
                });
                const data = await res.json();
                chatHistory.push({
                    role: 'assistant',
                    text: data.jawaban || 'Maaf, Sapa sedang memproses permintaanmu. Bisa ulangi pertanyaannya?',
                    recommendations: Array.isArray(data.recommendations) ? data.recommendations : []
                });
            } catch (e) {
                chatHistory.push({
                    role: 'assistant',
                    text: 'Maaf, koneksi ke asisten Sapa terganggu sementara. Silakan coba kirim pesan lagi.',
                    recommendations: []
                });
            } finally {
                isTypingReply = false;
                renderChatMessages();
            }
        }

        window.handleSendRealChat = function (event) {
            event.preventDefault();
            const input = document.getElementById('sapa-chat-input');
            if (!input) return;
            const text = input.value.trim();
            if (!text) return;
            input.value = '';
            sendChatMessageToBackend(text);
        };

        window.sendQuickChatPrompt = function (promptText) {
            sendChatMessageToBackend(promptText);
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSapaWelcomeModal();
                closeSapaChatbotPanel();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderConditionChips();
        });
    })();
</script>
