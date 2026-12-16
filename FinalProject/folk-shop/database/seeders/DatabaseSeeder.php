<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingAddress;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Users (Admin, 3 Sellers, 2 Customers — Tim & Teman FolkShop)
        $admin = User::updateOrCreate(
            ['email' => 'admin@folkshop.id'],
            [
                'name' => 'Admin Folkshop',
                'phone' => '081100001001',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $seller1 = User::updateOrCreate(
            ['email' => 'willy@folkshop.id'],
            [
                'name' => 'Willy Marcelius',
                'phone' => '081234560001',
                'role' => User::ROLE_SELLER,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $seller2 = User::updateOrCreate(
            ['email' => 'nathan@folkshop.id'],
            [
                'name' => 'Nathanael Oliver Amadhika Yuswana',
                'phone' => '081234560002',
                'role' => User::ROLE_SELLER,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $seller3 = User::updateOrCreate(
            ['email' => 'mario@folkshop.id'],
            [
                'name' => 'Mario Napitupulu',
                'phone' => '081234560003',
                'role' => User::ROLE_SELLER,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'rennard@folkshop.id'],
            [
                'name' => 'Rennard Filbert Tanjaya',
                'phone' => '081355550001',
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'adriel@folkshop.id'],
            [
                'name' => 'Adriel Mahira Dharma',
                'phone' => '081355550002',
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        // 2. Stores
        $store1 = Store::updateOrCreate(
            ['slug' => 'nusantara-craft-living'],
            [
                'user_id' => $seller1->id,
                'name' => 'Nusantara Craft & Living',
                'description' => 'Kurasi perlengkapan rumah estetik, kopi specialty Nusantara, dan karya kriya lokal berkualitas tinggi.',
                'city' => 'Surabaya',
                'address' => 'Jl. Dharmahusada Indah No. 48, Gubeng, Surabaya',
                'phone' => '031-5948201',
                'is_verified' => true,
                'status' => 'active',
            ]
        );

        $store2 = Store::updateOrCreate(
            ['slug' => 'karya-tech-official'],
            [
                'user_id' => $seller2->id,
                'name' => 'Karya Tech Official',
                'description' => 'Toko gadget, periferal kerja produktif, audio nirkabel, dan aksesori teknologi bergaransi resmi.',
                'city' => 'Bandung',
                'address' => 'Jl. Ir. H. Juanda No. 112, Dago, Bandung',
                'phone' => '022-2510944',
                'is_verified' => true,
                'status' => 'active',
            ]
        );

        $store3 = Store::updateOrCreate(
            ['slug' => 'loom-linen-studio'],
            [
                'user_id' => $seller3->id,
                'name' => 'Loom & Linen Studio',
                'description' => 'Busana harian bernuansa earth-tone, tas kanvas tenun, perawatan diri alami, dan perlengkapan gaya hidup.',
                'city' => 'Yogyakarta',
                'address' => 'Jl. Prawirotaman No. 27, Mergangsan, Yogyakarta',
                'phone' => '0274-381290',
                'is_verified' => true,
                'status' => 'active',
            ]
        );

        // 3. Categories (8 general e-commerce categories)
        $categoriesData = [
            ['name' => 'Elektronik & Gadget', 'slug' => 'elektronik-gadget', 'icon' => 'bi-laptop', 'description' => 'Perangkat elektronik, audio, keyboard, dan aksesori kerja modern.', 'sort_order' => 1],
            ['name' => 'Fashion & Pakaian', 'slug' => 'fashion-pakaian', 'icon' => 'bi-bag-heart', 'description' => 'Pakaian pria, wanita, dan busana kasual berbahan nyaman.', 'sort_order' => 2],
            ['name' => 'Rumah & Dekorasi', 'slug' => 'rumah-dekorasi', 'icon' => 'bi-house-heart', 'description' => 'Dekorasi ruang hangat, lampu meja, keramik, dan perlengkapan rumah.', 'sort_order' => 3],
            ['name' => 'Kopi & Kuliner', 'slug' => 'kopi-kuliner', 'icon' => 'bi-cup-hot', 'description' => 'Biji kopi Nusantara, teh artisan, dan camilan rumahan pilihan.', 'sort_order' => 4],
            ['name' => 'Kesehatan & Kecantikan', 'slug' => 'kesehatan-kecantikan', 'icon' => 'bi-heart-pulse', 'description' => 'Perawatan kulit alami, aromaterapi, dan kebutuhan harian.', 'sort_order' => 5],
            ['name' => 'Hobi & Alat Tulis', 'slug' => 'hobi-alat-tulis', 'icon' => 'bi-palette', 'description' => 'Jurnal kulit, pena kaligrafi, dan perlengkapan kreatif.', 'sort_order' => 6],
            ['name' => 'Olahraga & Outdoor', 'slug' => 'olahraga-outdoor', 'icon' => 'bi-bicycle', 'description' => 'Tumbler insulasi, matras yoga, dan perlengkapan aktivitas luar ruang.', 'sort_order' => 7],
            ['name' => 'Tas & Aksesori', 'slug' => 'tas-aksesori', 'icon' => 'bi-handbag', 'description' => 'Tas kanvas, ransel laptop, dompet kulit, dan aksesori harian.', 'sort_order' => 8],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // 4. Products (16 realistic products across 3 stores & 8 categories)
        $productsData = [
            [
                'store' => $store2,
                'category' => 'elektronik-gadget',
                'sku' => 'KT-AUD-001',
                'name' => 'Headphone Wireless ANC Studio Folk S2',
                'slug' => 'headphone-wireless-anc-studio-folk-s2',
                'short_description' => 'Active Noise Cancelling hingga 42dB, baterai 45 jam, bantalan memory foam lembut.',
                'description' => "Nikmati kejernihan audio kelas studio tanpa gangguan bising sekitar dengan Headphone Wireless ANC Studio Folk S2.\n\nFitur Utama:\n- Active Noise Cancelling (ANC) adaptif hingga 42dB\n- Driver dinamis 40mm dengan bass hangat dan vokal jernih\n- Daya tahan baterai hingga 45 jam (USB-C Fast Charging 10 menit = 5 jam pakai)\n- Bluetooth 5.3 multipoint (tersambung ke laptop & ponsel sekaligus)\n- Garansi resmi Karya Tech 1 tahun.",
                'price' => 489000,
                'original_price' => 699000,
                'stock' => 28,
                'weight_grams' => 320,
                'image' => 'uploads/products/headphone-anc.jpg',
                'is_flash_sale' => true,
                'sold_count' => 142,
            ],
            [
                'store' => $store2,
                'category' => 'elektronik-gadget',
                'sku' => 'KT-KBD-002',
                'name' => 'Mechanical Keyboard 75% Hot-Swap Warm Cream',
                'slug' => 'mechanical-keyboard-75-hotswap-warm-cream',
                'short_description' => 'Layout compact 75%, tactile brown switch, tri-mode (Bluetooth/2.4G/USB-C).',
                'description' => "Keyboard mekanikal compact 75% dengan perpaduan warna keycap Warm Cream & Terracotta yang mempercantik meja kerja Anda.\n\nSpesifikasi:\n- 82 tombol layout 75% + knob volume aluminium\n- Gasket mount dengan busa peredam suara (thocky & halus)\n- Tri-mode connectivity: USB-C, 2.4GHz Wireless, Bluetooth 5.1\n- PCB Hot-swappable 5-pin (kompatibel mayoritas switch)\n- Baterai 4000mAh tahan hingga 3 minggu penggunaan.",
                'price' => 625000,
                'original_price' => 780000,
                'stock' => 14,
                'weight_grams' => 860,
                'image' => 'uploads/products/mechanical-keyboard.jpg',
                'is_flash_sale' => true,
                'sold_count' => 98,
            ],
            [
                'store' => $store2,
                'category' => 'elektronik-gadget',
                'sku' => 'KT-PWR-003',
                'name' => 'Charger GaN 65W 3-Port Fast Charging Compact',
                'slug' => 'charger-gan-65w-3-port-fast-charging',
                'short_description' => 'Satu kepala charger untuk laptop, tablet, dan smartphone sekaligus dengan teknologi GaN.',
                'description' => "Ringkas dan bertenaga, Charger GaN 65W ini mampu mengisi daya MacBook, laptop USB-C, dan smartphone secara bersamaan tanpa cepat panas.\n\nKeunggulan:\n- 2x USB-C PD 3.0 (maks 65W) + 1x USB-A QC 3.0\n- Chip GaN generasi terbaru, 45% lebih kecil dari charger bawaan laptop\n- Proteksi arus berlebih, suhu berlebih, dan korsleting.",
                'price' => 219000,
                'original_price' => 279000,
                'stock' => 45,
                'weight_grams' => 160,
                'image' => 'uploads/products/gan-charger.jpg',
                'is_flash_sale' => false,
                'sold_count' => 210,
            ],
            [
                'store' => $store3,
                'category' => 'fashion-pakaian',
                'sku' => 'LL-SHRT-004',
                'name' => 'Kemeja Linen Oversize Terracotta Unisex',
                'slug' => 'kemeja-linen-oversize-terracotta-unisex',
                'short_description' => '100% katun linen bernapas, potongan santai cocok untuk kuliah, kerja, maupun liburan.',
                'description' => "Dibuat dari bahan Katun Linen alami pilihan yang adem dan jatuh lembut saat dikenakan di iklim tropis Indonesia.\n\nDetail Produk:\n- Material: Cotton Linen Premium 180gsm (tidak menerawang)\n- Potongan relaxed/oversize unisex (tersedia M, L, XL)\n- Kancing batok kelapa natural\n- Jahitan rapi standar butik Yogyakarta.",
                'price' => 185000,
                'original_price' => 245000,
                'stock' => 36,
                'weight_grams' => 280,
                'image' => 'uploads/products/linen-shirt.jpg',
                'is_flash_sale' => true,
                'sold_count' => 176,
            ],
            [
                'store' => $store3,
                'category' => 'fashion-pakaian',
                'sku' => 'LL-OUT-005',
                'name' => 'Jaket Chore Canvas Heritage Olive',
                'slug' => 'jaket-chore-canvas-heritage-olive',
                'short_description' => 'Jaket kerja kanvas tebal 12oz dengan 4 saku fungsional bergaya klasik modern.',
                'description' => "Terinspirasi dari workwear klasik, Jaket Chore Canvas ini dirancang untuk ketahanan jangka panjang sekaligus gaya kasual harian.\n\nDetail:\n- Bahan Kanvas Twill 12oz washed (lembut sejak pemakaian pertama)\n- 3 kantong depan + 1 kantong dalam tersembunyi\n- Warna Olive Earth mudah dipadukan dengan kaus putih atau kemeja.",
                'price' => 329000,
                'original_price' => null,
                'stock' => 4, // low stock for alert demo
                'weight_grams' => 620,
                'image' => 'uploads/products/chore-jacket.jpg',
                'is_flash_sale' => false,
                'sold_count' => 64,
            ],
            [
                'store' => $store1,
                'category' => 'rumah-dekorasi',
                'sku' => 'NC-LMP-006',
                'name' => 'Lampu Meja Keramik Terracotta Warm Glow',
                'slug' => 'lampu-meja-keramik-terracotta-warm-glow',
                'short_description' => 'Kap linen alami + kaki keramik buatan tangan, pencahayaan hangat 2700K untuk ruang santai.',
                'description' => "Hadirkan suasana ruang kerja dan kamar tidur yang tenang dengan Lampu Meja Keramik buatan pengrajin lokal.\n\nSpesifikasi:\n- Tinggi total 34 cm, diameter kap 20 cm\n- Kaki keramik terracotta bertekstur matte alami\n- Kap kain linen krem + bohlam LED 5W Warm White (termasuk dalam paket)\n- Saklar dimmer putar untuk mengatur intensitas cahaya.",
                'price' => 249000,
                'original_price' => 335000,
                'stock' => 19,
                'weight_grams' => 1250,
                'image' => 'uploads/products/ceramic-lamp.jpg',
                'is_flash_sale' => true,
                'sold_count' => 87,
            ],
            [
                'store' => $store1,
                'category' => 'rumah-dekorasi',
                'sku' => 'NC-MUG-007',
                'name' => 'Set Cangkir & Teko Keramik Artisan 4 Pcs',
                'slug' => 'set-cangkir-teko-keramik-artisan',
                'short_description' => 'Stoneware glasir krem berbintik alami, aman untuk microwave dan minuman panas.',
                'description' => "Set penyajian kopi dan teh buatan tangan dengan teknik glasir stoneware khas.\n\nIsi Paket:\n- 1x Teko Keramik 650ml dengan pegangan ergonomis\n- 3x Cangkir 220ml\n- Kemasan kotak kayu pinus & bubble wrap ganda (garansi pecah ganti baru).",
                'price' => 275000,
                'original_price' => null,
                'stock' => 22,
                'weight_grams' => 1400,
                'image' => 'uploads/products/ceramic-tea-set.jpg',
                'is_flash_sale' => false,
                'sold_count' => 53,
            ],
            [
                'store' => $store1,
                'category' => 'kopi-kuliner',
                'sku' => 'NC-COF-008',
                'name' => 'Kopi Arabika Gayo Honey Process 250g',
                'slug' => 'kopi-arabika-gayo-honey-process-250g',
                'short_description' => 'Single origin Aceh Gayo, notes gula aren, jeruk manis, dan cokelat lembut. Fresh roast!',
                'description' => "Disangrai dalam batch kecil setiap pekan untuk menjaga kesegaran aroma kopi Nusantara terbaik.\n\nProfil Rasa:\n- Origin: Takengon, Aceh Gayo (1.500 mdpl)\n- Proses: Red Honey\n- Tasting Notes: Brown Sugar, Sweet Orange, Milk Chocolate\n- Profil Sangrai: Medium (cocok untuk V60, Aeropress, maupun Espresso)\n- Tersedia bentuk biji utuh (whole bean) atau giling medium.",
                'price' => 88000,
                'original_price' => 115000,
                'stock' => 60,
                'weight_grams' => 280,
                'image' => 'uploads/products/gayo-coffee.jpg',
                'is_flash_sale' => true,
                'sold_count' => 312,
            ],
            [
                'store' => $store1,
                'category' => 'kopi-kuliner',
                'sku' => 'NC-TEA-009',
                'name' => 'Teh Artisan Melati & Chamomile Kaleng 80g',
                'slug' => 'teh-artisan-melati-chamomile-80g',
                'short_description' => 'Daun teh hijau pilihan dipadu bunga melati dan chamomile utuh untuk relaksasi sore.',
                'description' => "Racikan teh daun utuh (loose leaf) tanpa perisa buatan yang menghadirkan keharuman bunga melati dan ketenangan chamomile.\n\nSaran Penyeduhan:\n- 1 sendok teh untuk 250ml air bersuhu 85°C, seduh 3 menit.\n- Bisa diseduh ulang hingga 2–3 kali.",
                'price' => 69000,
                'original_price' => null,
                'stock' => 42,
                'weight_grams' => 150,
                'image' => 'uploads/products/artisan-tea.jpg',
                'is_flash_sale' => false,
                'sold_count' => 124,
            ],
            [
                'store' => $store3,
                'category' => 'kesehatan-kecantikan',
                'sku' => 'LL-SKN-010',
                'name' => 'Serum Wajah Niacinamide 5% + Centella 30ml',
                'slug' => 'serum-niacinamide-centella-30ml',
                'short_description' => 'Mencerahkan kulit kusam, menenangkan kemerahan, formula ringan bebas alkohol & parfum.',
                'description' => "Diformulasikan untuk kulit tropis yang sering terpapar matahari dan polusi. Membantu meratakan warna kulit dan menjaga skin barrier.\n\nKandungan Utama:\n- Niacinamide 5% grade dermatologis\n- Ekstrak Centella Asiatica & Panthenol\n- Sudah terdaftar BPOM & dermatologically tested.",
                'price' => 112000,
                'original_price' => 145000,
                'stock' => 54,
                'weight_grams' => 120,
                'image' => 'uploads/products/botanical-serum.jpg',
                'is_flash_sale' => true,
                'sold_count' => 238,
            ],
            [
                'store' => $store1,
                'category' => 'kesehatan-kecantikan',
                'sku' => 'NC-CND-011',
                'name' => 'Lilin Aromaterapi Soy Wax Sandalwood & Vanilla',
                'slug' => 'lilin-aromaterapi-sandalwood-vanilla',
                'short_description' => '100% soy wax alami dengan sumbu kayu yang berderak lembut, waktu bakar 40 jam.',
                'description' => "Lilin aromaterapi berbahan dasar lilin kedelai ramah lingkungan dengan paduan aroma kayu cendana hangat dan vanila lembut.\n\nDetail:\n- Berat bersih 180g dalam gelas amber elegan\n- Sumbu kayu alami menghasilkan suara crackling menenangkan\n- Bebas parafin & ftalat.",
                'price' => 95000,
                'original_price' => null,
                'stock' => 31,
                'weight_grams' => 340,
                'image' => 'uploads/products/soy-candle.jpg',
                'is_flash_sale' => false,
                'sold_count' => 91,
            ],
            [
                'store' => $store1,
                'category' => 'hobi-alat-tulis',
                'sku' => 'NC-JRN-012',
                'name' => 'Buku Jurnal Kulit A5 Dotted 120gsm Refillable',
                'slug' => 'buku-jurnal-kulit-a5-dotted-120gsm',
                'short_description' => 'Kertas ivory tebal anti tembus tinta, sampul kulit sintetis premium warna cognac.',
                'description' => "Teman mencatat ide, sketsa, maupun bullet journal harian Anda.\n\nSpesifikasi:\n- Ukuran A5 (14.8 x 21 cm), 192 halaman dotted 5mm\n- Kertas cream 120gsm aman untuk fountain pen & brush pen\n- Dilengkapi pita pembatas, karet pengikat, dan kantong belakang.",
                'price' => 128000,
                'original_price' => 159000,
                'stock' => 3, // low stock for alert demo
                'weight_grams' => 410,
                'image' => 'uploads/products/leather-journal.jpg',
                'is_flash_sale' => false,
                'sold_count' => 115,
            ],
            [
                'store' => $store2,
                'category' => 'olahraga-outdoor',
                'sku' => 'KT-TMB-013',
                'name' => 'Tumbler Vacuum Stainless 750ml Terracotta Matte',
                'slug' => 'tumbler-vacuum-stainless-750ml-terracotta',
                'short_description' => 'Tahan dingin 24 jam & panas 12 jam, lapisan powder-coat anti slip, bebas BPA.',
                'description' => "Botol minum insulasi dinding ganda berbahan Stainless Steel SUS 304 food-grade.\n\nKeunggulan:\n- Kapasitas lega 750ml dengan mulut lebar mudah dibersihkan\n- Tutup anti bocor dilengkapi pegangan lipat\n- Tidak berembun di luar saat diisi air es.",
                'price' => 149000,
                'original_price' => 199000,
                'stock' => 48,
                'weight_grams' => 380,
                'image' => 'uploads/products/vacuum-tumbler.jpg',
                'is_flash_sale' => true,
                'sold_count' => 264,
            ],
            [
                'store' => $store3,
                'category' => 'olahraga-outdoor',
                'sku' => 'LL-YOG-014',
                'name' => 'Matras Yoga Anti-Slip TPE 6mm + Tali Strap',
                'slug' => 'matras-yoga-anti-slip-tpe-6mm',
                'short_description' => 'Bantalan empuk ramah lutut, tekstur anti-selip dua sisi, ringan dibawa ke studio.',
                'description' => "Matras olahraga serbaguna berbahan TPE ramah lingkungan tanpa bau menyengat.\n\nSpesifikasi:\n- Ukuran 183 x 61 cm, ketebalan 6mm\n- Garis panduan alignment tubuh tercetak halus\n- Gratis tali strap pengikat untuk dibawa bepergian.",
                'price' => 179000,
                'original_price' => null,
                'stock' => 25,
                'weight_grams' => 950,
                'image' => 'uploads/products/yoga-mat.jpg',
                'is_flash_sale' => false,
                'sold_count' => 79,
            ],
            [
                'store' => $store3,
                'category' => 'tas-aksesori',
                'sku' => 'LL-BAG-015',
                'name' => 'Ransel Laptop Kanvas Anti-Air 15.6 Inch Sand',
                'slug' => 'ransel-laptop-kanvas-anti-air-15-inch',
                'short_description' => 'Kompartemen laptop empuk hingga 15.6 inch, kanvas water-repellent, aksen kulit vegtan.',
                'description' => "Tas punggung harian untuk mahasiswa dan pekerja kreatif dengan estetika hangat dan fungsionalitas tinggi.\n\nFitur:\n- Muat laptop 15.6 inch dengan busa pelindung 360°\n- 2 saku botol samping + saku akses cepat di depan\n- Tali bahu ergonomis empuk & strap koper di bagian belakang.",
                'price' => 295000,
                'original_price' => 385000,
                'stock' => 21,
                'weight_grams' => 740,
                'image' => 'uploads/products/canvas-backpack.jpg',
                'is_flash_sale' => true,
                'sold_count' => 189,
            ],
            [
                'store' => $store3,
                'category' => 'tas-aksesori',
                'sku' => 'LL-TOT-016',
                'name' => 'Tote Bag Kanvas Tenun Nusantara Everyday',
                'slug' => 'tote-bag-kanvas-tenun-nusantara',
                'short_description' => 'Kanvas tebal 14oz dengan ritsleting penuh, saku dalam, dan sentuhan motif tenun.',
                'description' => "Tote bag luas yang sanggup menampung laptop 14 inch, buku catatan, tumbler, dan kebutuhan harian Anda dengan rapi.\n\nDetail:\n- Dimensi 38 x 34 x 11 cm\n- Penutup ritsleting YKK + saku kecil beritsleting di dalam\n- Lapisan furing katun halus.",
                'price' => 135000,
                'original_price' => null,
                'stock' => 39,
                'weight_grams' => 350,
                'image' => 'uploads/products/woven-tote.jpg',
                'is_flash_sale' => false,
                'sold_count' => 147,
            ],
        ];

        $products = [];
        foreach ($productsData as $p) {
            $products[$p['slug']] = Product::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'store_id' => $p['store']->id,
                    'category_id' => $categories[$p['category']]->id,
                    'sku' => $p['sku'],
                    'name' => $p['name'],
                    'short_description' => $p['short_description'],
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'original_price' => $p['original_price'],
                    'stock' => $p['stock'],
                    'weight_grams' => $p['weight_grams'],
                    'image' => $p['image'],
                    'is_flash_sale' => $p['is_flash_sale'],
                    'is_active' => true,
                    'sold_count' => $p['sold_count'],
                ]
            );
        }

        // 5. Vouchers
        $vouchers = [];
        $vouchers['FOLK10'] = Voucher::updateOrCreate(
            ['code' => 'FOLK10'],
            [
                'name' => 'Diskon 10% Belanja FolkShop',
                'type' => 'percentage',
                'value' => 10,
                'min_purchase' => 100000,
                'max_discount' => 50000,
                'quota' => 200,
                'used_count' => 14,
                'starts_at' => now()->subDays(10),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );

        $vouchers['HEMAT25K'] = Voucher::updateOrCreate(
            ['code' => 'HEMAT25K'],
            [
                'name' => 'Potongan Langsung Rp 25.000',
                'type' => 'fixed',
                'value' => 25000,
                'min_purchase' => 150000,
                'max_discount' => null,
                'quota' => 150,
                'used_count' => 9,
                'starts_at' => now()->subDays(10),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );

        $vouchers['WELCOME15'] = Voucher::updateOrCreate(
            ['code' => 'WELCOME15'],
            [
                'name' => 'Promo Pengguna Baru 15%',
                'type' => 'percentage',
                'value' => 15,
                'min_purchase' => 75000,
                'max_discount' => 40000,
                'quota' => 100,
                'used_count' => 5,
                'starts_at' => now()->subDays(5),
                'expires_at' => now()->addMonths(2),
                'is_active' => true,
            ]
        );

        // 6. Shipping Addresses
        if ($customer1->shippingAddresses()->count() === 0) {
            ShippingAddress::create([
                'user_id' => $customer1->id,
                'label' => 'Kos ITS Keputih',
                'recipient_name' => 'Rennard Filbert Tanjaya',
                'phone' => '081355550001',
                'address_line' => 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60111',
                'is_default' => true,
            ]);

            ShippingAddress::create([
                'user_id' => $customer1->id,
                'label' => 'Rumah Orang Tua',
                'recipient_name' => 'Rennard Filbert Tanjaya',
                'phone' => '081355550001',
                'address_line' => 'Perumahan Graha Famili Blok C-12, Wiyung',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60227',
                'is_default' => false,
            ]);
        }

        if ($customer2->shippingAddresses()->count() === 0) {
            ShippingAddress::create([
                'user_id' => $customer2->id,
                'label' => 'Kantor',
                'recipient_name' => 'Adriel Mahira Dharma',
                'phone' => '081355550002',
                'address_line' => 'Jl. Asia Afrika No. 88, Lantai 4',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40112',
                'is_default' => true,
            ]);
        }

        // 7. Historical Orders, Payments, and Reviews (idempotent check)
        if (Order::count() === 0) {
            $seedOrders = [
                [
                    'code' => 'FS-20261207-A101',
                    'user' => $customer1,
                    'store' => $store2,
                    'voucher' => $vouchers['FOLK10'],
                    'items' => [
                        [$products['headphone-wireless-anc-studio-folk-s2'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 48900,
                    'status' => Order::STATUS_COMPLETED,
                    'payment_method' => Payment::METHOD_QRIS,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => 'JNT-8820194812',
                    'days_ago' => 6,
                    'reviews' => [
                        ['slug' => 'headphone-wireless-anc-studio-folk-s2', 'rating' => 5, 'comment' => 'ANC-nya benar-benar meredam suara bising kos! Bantalan empuk banget dipakai kerja lama dan pengiriman cepat.'],
                    ],
                ],
                [
                    'code' => 'FS-20261208-B202',
                    'user' => $customer2,
                    'store' => $store1,
                    'voucher' => null,
                    'items' => [
                        [$products['kopi-arabika-gayo-honey-process-250g'], 2],
                        [$products['lampu-meja-keramik-terracotta-warm-glow'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 0,
                    'status' => Order::STATUS_COMPLETED,
                    'payment_method' => Payment::METHOD_BANK_TRANSFER,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => 'SCP-7710293841',
                    'days_ago' => 5,
                    'reviews' => [
                        ['slug' => 'kopi-arabika-gayo-honey-process-250g', 'rating' => 5, 'comment' => 'Aroma gula arennya wangi banget saat diseduh V60. Pasti repeat order!'],
                        ['slug' => 'lampu-meja-keramik-terracotta-warm-glow', 'rating' => 5, 'comment' => 'Packing kayu super aman, warna keramik terracotta-nya bikin kamar langsung hangat dan estetik.'],
                    ],
                ],
                [
                    'code' => 'FS-20261209-C303',
                    'user' => $customer1,
                    'store' => $store3,
                    'voucher' => $vouchers['HEMAT25K'],
                    'items' => [
                        [$products['kemeja-linen-oversize-terracotta-unisex'], 1],
                        [$products['ransel-laptop-kanvas-anti-air-15-inch'], 1],
                    ],
                    'shipping_method' => 'Express Next Day (1 hari)',
                    'shipping_cost' => 28000,
                    'discount' => 25000,
                    'status' => Order::STATUS_COMPLETED,
                    'payment_method' => Payment::METHOD_EWALLET,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => 'JNE-YES-9901283',
                    'days_ago' => 4,
                    'reviews' => [
                        ['slug' => 'kemeja-linen-oversize-terracotta-unisex', 'rating' => 5, 'comment' => 'Bahan linennya adem banget tidak gerah, jahitan rapi dan warna persis foto.'],
                        ['slug' => 'ransel-laptop-kanvas-anti-air-15-inch', 'rating' => 4, 'comment' => 'Muat laptop 15 inch plus charger dan buku kuliah, kompartemen empuk.'],
                    ],
                ],
                [
                    'code' => 'FS-20261210-D404',
                    'user' => $customer2,
                    'store' => $store2,
                    'voucher' => null,
                    'items' => [
                        [$products['mechanical-keyboard-75-hotswap-warm-cream'], 1],
                        [$products['tumbler-vacuum-stainless-750ml-terracotta'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 0,
                    'status' => Order::STATUS_COMPLETED,
                    'payment_method' => Payment::METHOD_QRIS,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => 'JNT-4481920112',
                    'days_ago' => 3,
                    'reviews' => [
                        ['slug' => 'mechanical-keyboard-75-hotswap-warm-cream', 'rating' => 5, 'comment' => 'Suara switch-nya empuk dan thocky, pairing Bluetooth ke Mac dan Windows lancar jaya.'],
                        ['slug' => 'tumbler-vacuum-stainless-750ml-terracotta', 'rating' => 5, 'comment' => 'Es batu beneran awet dari pagi sampai malam, warna matte-nya cakep!'],
                    ],
                ],
                [
                    'code' => 'FS-20261211-E505',
                    'user' => $customer1,
                    'store' => $store3,
                    'voucher' => null,
                    'items' => [
                        [$products['serum-niacinamide-centella-30ml'], 2],
                        [$products['tote-bag-kanvas-tenun-nusantara'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 0,
                    'status' => Order::STATUS_SHIPPED,
                    'payment_method' => Payment::METHOD_EWALLET,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => 'SCP-6620194420',
                    'days_ago' => 2,
                    'reviews' => [],
                ],
                [
                    'code' => 'FS-20261212-F606',
                    'user' => $customer1,
                    'store' => $store1,
                    'voucher' => null,
                    'items' => [
                        [$products['set-cangkir-teko-keramik-artisan'], 1],
                        [$products['teh-artisan-melati-chamomile-80g'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 0,
                    'status' => Order::STATUS_PROCESSING,
                    'payment_method' => Payment::METHOD_QRIS,
                    'payment_status' => Payment::STATUS_PAID,
                    'tracking' => null,
                    'days_ago' => 1,
                    'reviews' => [],
                ],
                [
                    'code' => 'FS-20261213-G707',
                    'user' => $customer2,
                    'store' => $store2,
                    'voucher' => $vouchers['WELCOME15'],
                    'items' => [
                        [$products['charger-gan-65w-3-port-fast-charging'], 1],
                    ],
                    'shipping_method' => 'Hemat (SiCepat Halu · 3–5 hari)',
                    'shipping_cost' => 10000,
                    'discount' => 32850,
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'payment_method' => Payment::METHOD_BANK_TRANSFER,
                    'payment_status' => Payment::STATUS_WAITING,
                    'tracking' => null,
                    'days_ago' => 0,
                    'reviews' => [],
                ],
                [
                    'code' => 'FS-20261213-H808',
                    'user' => $customer1,
                    'store' => $store1,
                    'voucher' => null,
                    'items' => [
                        [$products['lilin-aromaterapi-sandalwood-vanilla'], 1],
                        [$products['buku-jurnal-kulit-a5-dotted-120gsm'], 1],
                    ],
                    'shipping_method' => 'Reguler (J&T / JNE · 2–3 hari)',
                    'shipping_cost' => 15000,
                    'discount' => 0,
                    'status' => Order::STATUS_PENDING_PAYMENT,
                    'payment_method' => Payment::METHOD_BANK_TRANSFER,
                    'payment_status' => Payment::STATUS_UNPAID,
                    'tracking' => null,
                    'days_ago' => 0,
                    'reviews' => [],
                ],
            ];

            foreach ($seedOrders as $so) {
                $createdAt = now()->subDays($so['days_ago'])->setTime(10, 30);
                $subtotal = 0;
                foreach ($so['items'] as [$prod, $qty]) {
                    $subtotal += (float) $prod->price * $qty;
                }
                $total = max(0, $subtotal + $so['shipping_cost'] - $so['discount']);

                $order = Order::create([
                    'order_code' => $so['code'],
                    'checkout_batch' => 'BCH-SEED-' . substr($so['code'], -4),
                    'user_id' => $so['user']->id,
                    'store_id' => $so['store']->id,
                    'voucher_id' => $so['voucher']?->id,
                    'shipping_recipient' => $so['user']->name,
                    'shipping_phone' => $so['user']->phone,
                    'shipping_address' => $so['user']->id === $customer1->id
                        ? 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo'
                        : 'Jl. Asia Afrika No. 88, Lantai 4',
                    'shipping_city' => $so['user']->id === $customer1->id ? 'Surabaya' : 'Bandung',
                    'shipping_province' => $so['user']->id === $customer1->id ? 'Jawa Timur' : 'Jawa Barat',
                    'shipping_postal_code' => $so['user']->id === $customer1->id ? '60111' : '40112',
                    'shipping_method' => $so['shipping_method'],
                    'shipping_cost' => $so['shipping_cost'],
                    'tracking_number' => $so['tracking'],
                    'subtotal' => $subtotal,
                    'discount_amount' => $so['discount'],
                    'total_amount' => $total,
                    'status' => $so['status'],
                    'paid_at' => $so['payment_status'] === Payment::STATUS_PAID ? $createdAt->copy()->addMinutes(12) : null,
                    'shipped_at' => in_array($so['status'], [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED], true) ? $createdAt->copy()->addHours(8) : null,
                    'completed_at' => $so['status'] === Order::STATUS_COMPLETED ? $createdAt->copy()->addDays(2) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($so['items'] as [$prod, $qty]) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'product_price' => $prod->price,
                        'product_image' => $prod->image,
                        'quantity' => $qty,
                        'subtotal' => (float) $prod->price * $qty,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'payment_code' => 'PAY-' . substr($so['code'], 3),
                    'method' => $so['payment_method'],
                    'amount' => $total,
                    'status' => $so['payment_status'],
                    'proof_image' => $so['payment_status'] === Payment::STATUS_WAITING ? 'uploads/payments/sample-transfer-proof.svg' : null,
                    'verified_by' => $so['payment_status'] === Payment::STATUS_PAID ? $admin->id : null,
                    'verified_at' => $so['payment_status'] === Payment::STATUS_PAID ? $createdAt->copy()->addMinutes(12) : null,
                    'notes' => $so['payment_status'] === Payment::STATUS_WAITING
                        ? 'Menunggu verifikasi bukti transfer oleh Admin.'
                        : ($so['payment_status'] === Payment::STATUS_PAID ? 'Pembayaran terverifikasi.' : null),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($so['reviews'] as $rev) {
                    Review::create([
                        'user_id' => $so['user']->id,
                        'product_id' => $products[$rev['slug']]->id,
                        'order_id' => $order->id,
                        'rating' => $rev['rating'],
                        'comment' => $rev['comment'],
                        'created_at' => $createdAt->copy()->addDays(2),
                        'updated_at' => $createdAt->copy()->addDays(2),
                    ]);
                }
            }

            // Seed 2 starter cart items & 2 wishlists for customer1 so demo is immediately lively
            CartItem::updateOrCreate(
                ['user_id' => $customer1->id, 'product_id' => $products['kopi-arabika-gayo-honey-process-250g']->id],
                ['quantity' => 2, 'is_selected' => true]
            );
            CartItem::updateOrCreate(
                ['user_id' => $customer1->id, 'product_id' => $products['tumbler-vacuum-stainless-750ml-terracotta']->id],
                ['quantity' => 1, 'is_selected' => true]
            );

            Wishlist::updateOrCreate([
                'user_id' => $customer1->id,
                'product_id' => $products['lampu-meja-keramik-terracotta-warm-glow']->id,
            ]);
            Wishlist::updateOrCreate([
                'user_id' => $customer1->id,
                'product_id' => $products['mechanical-keyboard-75-hotswap-warm-cream']->id,
            ]);
        }
    }
}
