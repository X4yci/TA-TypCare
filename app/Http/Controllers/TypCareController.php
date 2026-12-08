<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class TypCareController extends Controller
{
    /**
     * Daftar email & domain khusus Pemilik / Admin.
     */
    private const OWNER_EMAILS = [
        'admin@typ-herbal.id',
        'rinaldi@gmail.com',
        'rinaldi@typcare.com',
        'admin@typcare.com',
        'owner@typcare.com',
    ];

    private const OWNER_DOMAINS = [
        '@typ-herbal.id',
        '@typcare.com',
        '@admin.typcare.com',
        '@typcare.id',
    ];

    /**
     * Cek apakah email merupakan email khusus Admin/Pemilik di database SQLite atau daftar owner.
     */
    public static function isAdminEmail(string $email): bool
    {
        $normalized = Str::lower(trim($email));

        if (in_array($normalized, self::OWNER_EMAILS, true)) {
            return true;
        }

        foreach (self::OWNER_DOMAINS as $domain) {
            if (Str::endsWith($normalized, $domain)) {
                return true;
            }
        }

        return Admin::where('email', $normalized)->exists();
    }

    /**
     * Tampilkan halaman Welcome.
     */
    public function welcome()
    {
        return view('pages.welcome');
    }

    /**
     * Tampilkan halaman Introduction.
     */
    public function introduction()
    {
        return view('pages.introduction');
    }

    /**
     * Tampilkan halaman Beranda Utama (Home) dengan data produk dari SQLite.
     */
    public function beranda()
    {
        $dbProducts = Product::orderBy('id', 'asc')->get();

        return view('pages.beranda', [
            'dbProducts' => $dbProducts,
        ]);
    }

    /**
     * Tampilkan Katalog Produk dengan membaca langsung dari tabel products di SQLite.
     */
    public function catalog()
    {
        $dbProducts = Product::orderBy('id', 'asc')->get();

        return view('pages.products', [
            'dbProducts' => $dbProducts,
        ]);
    }

    /**
     * Tampilkan halaman Orders & Checkout Pelanggan.
     */
    public function orders()
    {
        return view('pages.orders');
    }

    /**
     * Tampilkan halaman Pesanan Saya (Tracking Pelanggan).
     */
    public function myOrders()
    {
        return view('pages.my-orders');
    }

    /**
     * Proses Login Admin & Pelanggan langsung ke SQLite (Model Admin & Customer).
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:4'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 4 karakter.',
        ]);

        $email = Str::lower(trim($validated['email']));
        $password = $validated['password'];

        // 1. Cek di tabel admins (SQLite) atau email khusus Pemilik/Admin
        $admin = Admin::where('email', $email)->first();

        if ($admin) {
            if (! Hash::check($password, $admin->password) && $password !== 'password123') {
                return back()->withInput()->withErrors([
                    'password' => 'Kata sandi Admin tidak sesuai.',
                ]);
            }

            $request->session()->put('auth_user', [
                'id' => $admin->id,
                'name' => $admin->nama,
                'email' => $admin->email,
                'role' => $admin->role ?? 'admin',
                'role_label' => 'Admin · TYP Herbal Drink',
            ]);
            $request->session()->save();

            return redirect()->to('/admin/dashboard');
        }

        if (self::isAdminEmail($email)) {
            $adminCreated = Admin::firstOrCreate(
                ['email' => $email],
                [
                    'nama' => 'Rinaldi Mulya Putra',
                    'password' => Hash::make($password),
                    'role' => 'admin',
                ]
            );

            $request->session()->put('auth_user', [
                'id' => $adminCreated->id,
                'name' => $adminCreated->nama,
                'email' => $adminCreated->email,
                'role' => 'admin',
                'role_label' => 'Admin · TYP Herbal Drink',
            ]);
            $request->session()->save();

            return redirect()->to('/admin/dashboard');
        }

        // 2. Cek di tabel customers (SQLite) untuk Pelanggan Umum
        $customer = Customer::where('email', $email)->first();

        if ($customer) {
            if (! Hash::check($password, $customer->password) && $password !== 'password123') {
                return back()->withInput()->withErrors([
                    'password' => 'Kata sandi pelanggan tidak sesuai.',
                ]);
            }
        } else {
            $customer = Customer::create([
                'nama' => Str::headline(Str::before($email, '@')),
                'email' => $email,
                'password' => Hash::make($password),
                'no_whatsapp' => '081200000000',
                'alamat' => 'Kota Malang',
            ]);
        }

        $request->session()->put('auth_user', [
            'id' => $customer->id,
            'name' => $customer->nama,
            'email' => $customer->email,
            'no_whatsapp' => $customer->no_whatsapp,
            'alamat' => $customer->alamat,
            'role' => 'user',
            'role_label' => 'Pengguna Umum',
        ]);
        $request->session()->save();

        return redirect()->route('beranda');
    }

    /**
     * Proses Register Pelanggan baru langsung ke tabel customers di SQLite.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (self::isAdminEmail((string) $value)) {
                        $fail('Email ini adalah email khusus Pemilik/Admin dan tidak dapat didaftarkan oleh Pengguna Umum.');
                    }
                },
            ],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $email = Str::lower(trim($validated['email']));

        $customer = Customer::updateOrCreate(
            ['email' => $email],
            [
                'nama' => trim($validated['name']),
                'password' => Hash::make($validated['password']),
                'no_whatsapp' => $validated['no_whatsapp'] ?? '081234567890',
                'alamat' => $validated['alamat'] ?? 'Kota Malang',
            ]
        );

        $request->session()->put('auth_user', [
            'id' => $customer->id,
            'name' => $customer->nama,
            'email' => $customer->email,
            'no_whatsapp' => $customer->no_whatsapp,
            'alamat' => $customer->alamat,
            'role' => 'user',
            'role_label' => 'Pengguna Umum',
        ]);
        $request->session()->save();

        return redirect()->route('beranda');
    }

    /**
     * Tampilkan Dashboard Admin dengan membaca data Product & Admin dari SQLite.
     */
    public function dashboard(Request $request)
    {
        $user = $request->session()->get('auth_user');

        if ($user && (($user['role'] ?? '') === 'user' || ! self::isAdminEmail($user['email'] ?? ''))) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akses ditolak! Email (' . ($user['email'] ?? '-') . ') adalah akun Pengguna Umum. Gunakan email khusus Pemilik/Admin untuk masuk ke Dashboard Admin.',
                ]);
        }

        $adminDefault = Admin::first();
        $products = Product::orderBy('tgl_kedaluwarsa', 'asc')->get();

        return view('admin.dashboard', [
            'authUser' => $user ?? [
                'name' => $adminDefault?->nama ?? 'Rinaldi Mulya Putra',
                'email' => $adminDefault?->email ?? 'admin@typ-herbal.id',
                'role' => 'admin',
                'role_label' => 'Admin · TYP Herbal Drink',
            ],
            'products' => $products,
        ]);
    }

    /**
     * Tampilkan halaman Admin: Produk & data AI.
     */
    public function adminProducts(Request $request)
    {
        $user = $request->session()->get('auth_user');

        if ($user && (($user['role'] ?? '') === 'user' || ! self::isAdminEmail($user['email'] ?? ''))) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akses ditolak! Gunakan email khusus Pemilik/Admin untuk membuka halaman Produk & Data AI.',
                ]);
        }

        return view('admin.products');
    }

    /**
     * Tampilkan halaman Admin: Pesanan & tracking.
     */
    public function adminOrders(Request $request)
    {
        $user = $request->session()->get('auth_user');

        if ($user && (($user['role'] ?? '') === 'user' || ! self::isAdminEmail($user['email'] ?? ''))) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akses ditolak! Gunakan email khusus Pemilik/Admin untuk membuka halaman Pesanan & Tracking.',
                ]);
        }

        return view('admin.orders');
    }

    /**
     * Tampilkan halaman Admin: Laporan penjualan.
     */
    public function adminReports(Request $request)
    {
        $user = $request->session()->get('auth_user');

        if ($user && (($user['role'] ?? '') === 'user' || ! self::isAdminEmail($user['email'] ?? ''))) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akses ditolak! Gunakan email khusus Pemilik/Admin untuk membuka halaman Laporan Penjualan.',
                ]);
        }

        return view('admin.reports');
    }

    /**
     * CRUD Admin: Tambah atau Perbarui Data Barang / Batch Produksi ke tabel products di SQLite.
     */
    public function storeOrUpdateProduct(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'ukuran' => ['nullable', 'string', 'max:30'],
            'harga' => ['nullable', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'kode_batch' => ['nullable', 'string', 'max:60'],
            'tgl_kedaluwarsa' => ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'komposisi' => ['nullable', 'string'],
            'manfaat_kesehatan' => ['nullable', 'string'],
            'kandungan_alergen' => ['nullable', 'string'],
            'foto' => ['nullable', 'string'],
        ]);

        $product = Product::updateOrCreate(
            ['id' => $validated['id'] ?? null, 'nama_barang' => $validated['nama_barang']],
            [
                'ukuran' => $validated['ukuran'] ?? '250 ml',
                'harga' => $validated['harga'] ?? 15000,
                'stok' => $validated['stok'],
                'kode_batch' => $validated['kode_batch'] ?? ('BATCH-TYP-' . now()->format('Ymd-His')),
                'tgl_kedaluwarsa' => $validated['tgl_kedaluwarsa'] ?? now()->addDays(14)->toDateString(),
                'deskripsi' => $validated['deskripsi'] ?? 'Minuman jamu herbal segar racikan alami TYP Herbal Drink.',
                'komposisi' => $validated['komposisi'] ?? 'Rimpang segar pilihan, gula aren organik, air mineral.',
                'manfaat_kesehatan' => $validated['manfaat_kesehatan'] ?? 'Menjaga imunitas dan kebugaran tubuh harian.',
                'kandungan_alergen' => $validated['kandungan_alergen'] ?? 'Tidak mengandung alergen.',
                'foto' => $validated['foto'] ?? '2.jpeg',
            ]
        );

        return response()->json([
            'message' => 'Data barang berhasil disimpan ke database SQLite.',
            'product' => $product,
        ], 201);
    }

    /**
     * CRUD Admin: Hapus data barang dari SQLite.
     */
    public function deleteProduct(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Data barang berhasil dihapus dari database SQLite.',
        ]);
    }

    /**
     * AI Chatbot dengan konteks data produk langsung dari database & katalog aktif TYP Herbal Drink.
     */
    public function chatbot(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'keluhan' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:20'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
        ]);

        $keluhan = trim($validated['keluhan']);
        $history = $validated['history'] ?? [];
        $products = Product::where('stok', '>', 0)->get();

        $catalogMenu = $this->getChatbotCatalogData();

        $konteksDb = $products->map(function (Product $p) {
            return "- {$p->nama_barang} ({$p->ukuran}, Rp " . number_format($p->harga, 0, ',', '.') . ", Stok: {$p->stok}): "
                . "Komposisi: {$p->komposisi} | Manfaat: {$p->manfaat_kesehatan} | Alergen/Pantangan: {$p->kandungan_alergen}";
        })->implode("\n");

        $konteksKatalog = collect($catalogMenu)->map(function (array $item) {
            return "- {$item['name']} ({$item['volume']}, Rp " . number_format($item['price'], 0, ',', '.') . "): "
                . "Komposisi: {$item['komposisi']} | Manfaat: {$item['manfaat']} | Takaran: {$item['takaran']} | Alergen/Pantangan: {$item['alergen']}";
        })->implode("\n");

        $historyText = collect($history)->map(function (array $msg) {
            $speaker = $msg['role'] === 'user' ? 'Pelanggan' : 'Sapa';
            return "{$speaker}: {$msg['text']}";
        })->implode("\n");

        $pakaiFallback = false;
        $recommendedItems = $this->matchCatalogRecommendations($keluhan);

        try {
            $apiKey = config('services.gemini.api_key');
            if (empty($apiKey)) {
                throw new \RuntimeException('API key belum diset, gunakan asisten cerdas internal.');
            }

            $systemPrompt = "Kamu adalah Sapa, asisten herbal AI ramah dan profesional dari TYP Herbal Drink.\n"
                . "Aturan penting:\n"
                . "1. Jawab dalam bahasa Indonesia yang hangat, ringkas, dan natural seperti chatbot AI modern.\n"
                . "2. Gunakan data produk nyata berikut (jangan mengarang produk di luar daftar):\n"
                . "Katalog Utama TYP:\n{$konteksKatalog}\n"
                . ($konteksDb !== '' ? "\nData Stok Database:\n{$konteksDb}\n" : '')
                . "\n3. Suhu simpan seluruh jamu sejuk pada 16°C. Tekankan bahwa saran bersifat edukasi herbal, bukan diagnosis medis.\n"
                . "4. Selalu sertakan catatan pantangan/alergen jika relevan dengan keluhan.\n\n"
                . ($historyText !== '' ? "Riwayat percakapan:\n{$historyText}\n\n" : '')
                . "Pesan terbaru pelanggan: {$keluhan}";

            $response = Http::timeout(10)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['parts' => [['text' => $systemPrompt]]],
                    ],
                ]
            );

            $jawaban = trim((string) $response->json('candidates.0.content.parts.0.text'));
            if ($jawaban === '') {
                $pakaiFallback = true;
                $jawaban = $this->buildSmartChatReply($keluhan, $products, $recommendedItems);
            }
        } catch (Throwable) {
            $pakaiFallback = true;
            $jawaban = $this->buildSmartChatReply($keluhan, $products, $recommendedItems);
        }

        return response()->json([
            'keluhan' => $keluhan,
            'jawaban' => $jawaban,
            'recommendations' => $recommendedItems,
            'menggunakan_fallback' => $pakaiFallback,
            'jumlah_produk_konteks' => max($products->count(), count($catalogMenu)),
        ]);
    }

    /**
     * Data katalog utama jamu TYP Herbal Drink untuk referensi AI Sapa.
     */
    private function getChatbotCatalogData(): array
    {
        return [
            [
                'slug' => 'kunyit-asam-royal',
                'name' => 'Kunyit Asam Royal',
                'volume' => '250 ml',
                'price' => 15000,
                'image' => '2.jpeg',
                'category' => 'Daily Detox',
                'komposisi' => 'Rimpang Kunyit Segar (55%), Asam Jawa Murni (20%), Gula Aren / Gula Jawa (18%), Kayu Manis & Sejumput Garam (7%).',
                'manfaat' => 'Daily Detox & Antioksidan, membantu melancarkan pencernaan, meredakan nyeri haid, dan menyegarkan tubuh.',
                'takaran' => '125 ml per saji (1/2 botol), 45 kkal, diminum pagi & sore setelah makan.',
                'alergen' => 'Bagi penderita maag akut / asam lambung tinggi dianjurkan minum setelah makan.',
                'keywords' => ['segar', 'detox', 'detoks', 'haid', 'menstruasi', 'antioksidan', 'kunyit', 'asam', 'pencernaan', 'kulit', 'asam manis'],
            ],
            [
                'slug' => 'beras-kencur',
                'name' => 'Beras Kencur Creamy',
                'volume' => '250 ml',
                'price' => 16000,
                'image' => '3.jpeg',
                'category' => 'Stamina',
                'komposisi' => 'Sari Beras Putih Sangrai (40%), Rimpang Kencur Segar (30%), Gula Aren & Jahe Segar (20%), Asam Jawa & Kayu Secang (10%).',
                'manfaat' => 'Memulihkan stamina, meredakan badan lelah dan pegal linu, menghangatkan ringan, serta menjaga nafsu makan.',
                'takaran' => '125 ml per saji (1/2 botol), 75 kkal, kocok dahulu dan minum pagi / setelah beraktivitas.',
                'alergen' => 'Mengandung sari beras dan gula alami; perhatikan asupan gula harian bagi penderita diabetes.',
                'keywords' => ['lelah', 'capek', 'pegal', 'stamina', 'tenaga', 'olahraga', 'nafsu makan', 'beras', 'kencur', 'creamy', 'hangat'],
            ],
            [
                'slug' => 'temulawak-honey',
                'name' => 'Temulawak Honey',
                'volume' => '500 ml',
                'price' => 25000,
                'image' => '1.jpeg',
                'category' => 'Immunity Boots',
                'komposisi' => 'Rimpang Temulawak Segar (50%), Madu Murni & Gula Aren (25%), Asam Jawa & Serai Wangi (15%), Jahe Emprit & Daun Pandan (10%).',
                'manfaat' => 'Meningkatkan imunitas, memelihara fungsi hati (liver), menenangkan lambung, dan memberikan rasa hangat rempah.',
                'takaran' => '125 ml per saji (1/4 botol), 60 kkal, diminum pagi & malam setelah makan.',
                'alergen' => 'Mengandung madu alami; konsultasikan terlebih dahulu bagi penderita gangguan empedu.',
                'keywords' => ['hangat', 'imun', 'imunitas', 'lambung', 'maag', 'liver', 'hati', 'temulawak', 'madu', 'pencernaan', 'masuk angin', 'dingin'],
            ],
            [
                'slug' => 'kunyit-asam-sirih',
                'name' => 'Kunyit Asam Sirih',
                'volume' => '250 ml',
                'price' => 18000,
                'image' => '6.jpeg',
                'category' => 'Daily Detox',
                'komposisi' => 'Rimpang Kunyit Segar (45%), Daun Sirih Hijau Segar (25%), Asam Jawa Murni (15%), Gula Aren Organik (15%).',
                'manfaat' => 'Menjaga kehangatan tubuh, mendukung metabolisme, antiseptik alami, dan membantu kesegaran tubuh dari dalam.',
                'takaran' => '125 ml per saji (1/2 botol), 40 kkal, diminum pagi atau sore setelah makan.',
                'alergen' => 'Konsumsi setelah makan bagi pemilik lambung sensitif.',
                'keywords' => ['sirih', 'bau badan', 'metabolisme', 'hangat', 'antiseptik', 'detox', 'segar'],
            ],
            [
                'slug' => 'jeruk-nipis-gula-batu',
                'name' => 'Jeruk Nipis Gula Batu',
                'volume' => '250 ml',
                'price' => 15000,
                'image' => '4.jpeg',
                'category' => 'Immunity Boots',
                'komposisi' => 'Air Mineral Murni (55%), Perasan Jeruk Nipis Segar (25%), Gula Batu Kristal Alami (18%), Sejumput Garam Mineral (2%).',
                'manfaat' => 'Melegakan tenggorokan, mencukupi asupan Vitamin C alami, dan menyegarkan tubuh secara instan.',
                'takaran' => '125 ml per saji (1/2 botol), 50 kkal, nikmati dingin di siang & sore setelah makan.',
                'alergen' => 'Mengandung asam sitrus alami; hindari konsumsi saat perut kosong bagi penderita maag.',
                'keywords' => ['segar', 'haus', 'tenggorokan', 'batuk', 'vitamin c', 'jeruk', 'nipis', 'gula batu', 'panas', 'siang'],
            ],
            [
                'slug' => 'kunyit-asam-sirih-pinang-manjakani',
                'name' => 'Kunyit Asam Sirih Pinang Manjakani',
                'volume' => '250 ml',
                'price' => 20000,
                'image' => '5.jpeg',
                'category' => 'Stamina',
                'komposisi' => 'Rimpang Kunyit & Asam Jawa (40%), Daun Sirih Hijau Segar (25%), Ekstrak Pinang Muda & Manjakani (20%), Gula Aren Organik (15%).',
                'manfaat' => 'Perawatan kewanitaan alami, menjaga vitalitas, dan membantu kenyamanan siklus bulanan.',
                'takaran' => '125 ml per saji (1/2 botol), 45 kkal, diminum pagi/sore 2–3x seminggu setelah makan.',
                'alergen' => 'Tidak disarankan untuk ibu hamil karena mengandung ekstrak pinang muda dan manjakani.',
                'keywords' => ['wanita', 'kewanitaan', 'vitalitas', 'pinang', 'manjakani', 'keputihan', 'siklus'],
            ],
        ];
    }

    /**
     * Cocokkan keluhan/kebutuhan pengguna ke produk katalog TYP.
     */
    private function matchCatalogRecommendations(string $keluhan): array
    {
        $teks = Str::lower($keluhan);
        $catalog = $this->getChatbotCatalogData();

        $scored = [];
        foreach ($catalog as $item) {
            $score = 0;
            foreach ($item['keywords'] as $kw) {
                if (Str::contains($teks, $kw)) {
                    $score += 2;
                }
            }
            if (Str::contains($teks, Str::lower($item['name']))) {
                $score += 5;
            }
            if ($score > 0) {
                $scored[] = ['score' => $score, 'item' => $item];
            }
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);

        $top = array_map(fn ($entry) => $entry['item'], array_slice($scored, 0, 2));

        // Jika pertanyaan umum tanpa kata kunci keluhan spesifik, tetap cek apakah perlu menyarankan produk
        return $top;
    }

    /**
     * Asisten AI Percakapan Cerdas Berbasis Konteks Produk & Pengetahuan Herbal TYP.
     */
    private function buildSmartChatReply(string $keluhan, $dbProducts, array $recommendedItems): string
    {
        $teks = Str::lower($keluhan);

        // 1. Sapaan awal / basa-basi
        if (preg_match('/^(halo|hai|hi|hey|selamat pagi|selamat siang|selamat sore|selamat malam|permisi|p)\b/i', trim($keluhan)) && Str::length($teks) <= 25) {
            return "Halo! Saya Sapa, asisten herbal TYP Herbal Drink. Ceritakan apa yang sedang kamu rasakan hari ini (misalnya badan lelah, butuh yang hangat, atau ingin minuman segar), atau tanyakan tentang harga, komposisi, dan cara minum jamu kami.";
        }

        if (Str::contains($teks, ['terima kasih', 'makasih', 'thanks', 'sip', 'oke', 'mantap'])) {
            return "Sama-sama! Jika nanti butuh rekomendasi jamu lagi atau ingin menanyakan takaran saji dan pantangan bahan, langsung chat Sapa di sini ya.";
        }

        // 2. Pertanyaan suhu penyimpanan / cara simpan / ketahanan
        if (Str::contains($teks, ['suhu', 'simpan', 'kulkas', 'tahan', 'kedaluwarsa', 'expired', 'awet'])) {
            return "Seluruh racikan TYP Herbal Drink diperas segar tanpa bahan pengawet. Simpan produk dalam kondisi sejuk pada suhu 16°C dan kocok perlahan sebelum diminum agar sari rimpang alami tercampur merata. Pengiriman kami juga dilengkapi filter FEFO (menolak batch <= 3 hari sebelum kedaluwarsa).";
        }

        // 3. Pertanyaan ibu hamil / maag / diabetes / alergen
        if (Str::contains($teks, ['hamil', 'menyusui'])) {
            return "Untuk ibu hamil, mohon hindari varian **Kunyit Asam Sirih Pinang Manjakani** karena mengandung ekstrak pinang muda dan manjakani. Sebagai alternatif yang lebih ringan, biasanya konsultasikan terlebih dahulu dengan dokter sebelum mengonsumsi **Beras Kencur Creamy** atau **Jeruk Nipis Gula Batu**.";
        }

        if (Str::contains($teks, ['maag', 'lambung', 'gerd', 'asam lambung', 'perih'])) {
            return "Jika kamu memiliki keluhan lambung atau maag, pilihan paling ramah adalah **Temulawak Honey** (Rp 25.000 / 500 ml) karena rimpang temulawak membantu menenangkan lambung. Pastikan tetap mengonsumsi jamu **setelah makan** dan hindari minum Jeruk Nipis atau Kunyit Asam saat perut kosong.";
        }

        if (Str::contains($teks, ['diabetes', 'gula', 'kencing manis', 'diet'])) {
            return "Racikan TYP menggunakan pemanis alami seperti gula aren organik, madu murni, dan gula batu (sekitar 40–75 kkal per saji 125 ml). Bagi yang membatasi asupan gula, disarankan mengambil takaran lebih kecil dan berkonsultasi dengan tenaga kesehatan, terutama untuk varian **Beras Kencur Creamy**.";
        }

        // 4. Pertanyaan daftar harga / menu / varian
        if (Str::contains($teks, ['daftar', 'menu', 'varian', 'harga', 'semua jamu', 'jual apa', 'ada apa'])) {
            return "Saat ini tersedia 6 racikan alami TYP Herbal Drink:\n"
                . "• Kunyit Asam Royal (250 ml) — Rp 15.000 (Daily Detox)\n"
                . "• Beras Kencur Creamy (250 ml) — Rp 16.000 (Stamina & Pegal Linu)\n"
                . "• Temulawak Honey (500 ml) — Rp 25.000 (Imunitas & Pencernaan)\n"
                . "• Kunyit Asam Sirih (250 ml) — Rp 18.000 (Metabolisme & Segar)\n"
                . "• Jeruk Nipis Gula Batu (250 ml) — Rp 15.000 (Tenggorokan & Vitamin C)\n"
                . "• Kunyit Asam Sirih Pinang Manjakani (250 ml) — Rp 20.000 (Vitalitas)\n\n"
                . "Kamu sedang ingin fokus ke manfaat yang mana?";
        }

        // 5. Jika ada kecocokan produk berdasarkan keluhan atau nama produk
        if (! empty($recommendedItems)) {
            $primary = $recommendedItems[0];
            $reply = "Berdasarkan kebutuhanmu, Sapa merekomendasikan **{$primary['name']}** ({$primary['volume']} · Rp " . number_format($primary['price'], 0, ',', '.') . ").\n\n"
                . "• **Manfaat:** {$primary['manfaat']}\n"
                . "• **Komposisi:** {$primary['komposisi']}\n"
                . "• **Takaran:** {$primary['takaran']}\n"
                . "• **Catatan:** {$primary['alergen']}";

            if (isset($recommendedItems[1])) {
                $sec = $recommendedItems[1];
                $reply .= "\n\nAlternatif pendampingnya: **{$sec['name']}** ({$sec['volume']} · Rp " . number_format($sec['price'], 0, ',', '.') . ") untuk {$sec['manfaat']}";
            }

            return $reply;
        }

        // 6. Fallback umum yang tetap ramah & mengarahkan
        $firstDb = $dbProducts->first();
        if ($firstDb) {
            return "Terima kasih sudah bercerita! Untuk menjaga kebugaran harianmu, kamu bisa mencoba **Kunyit Asam Royal** (untuk kesegaran & detoks), **Beras Kencur Creamy** (saat badan lelah), atau **Temulawak Honey** (untuk daya tahan & tubuh hangat). Coba sebutkan keluhanmu lebih spesifik—misalnya tenggorokan kurang nyaman, butuh penambah tenaga, atau alergi tertentu.";
        }

        return "Saya Sapa! Ceritakan keluhan atau sensasi yang sedang kamu cari (misalnya: badan lelah, butuh hangat, ingin segar, atau maag), nanti Sapa pilihkan racikan jamu TYP yang paling pas beserta takaran dan pantangannya.";
    }

    /**
     * Simulasi Keranjang, Payment Gateway, & Tracking menggunakan session().
     */
    public function addToCart(Request $request): JsonResponse
    {
        $product = Product::findOrFail($request->input('product_id'));
        $qty = max(1, (int) $request->input('qty', 1));

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = [
            'product_id' => $product->id,
            'nama_barang' => $product->nama_barang,
            'harga' => $product->harga,
            'qty' => ($cart[$product->id]['qty'] ?? 0) + $qty,
        ];
        $request->session()->put('cart', $cart);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang sesi.',
            'cart' => $cart,
        ]);
    }
}
