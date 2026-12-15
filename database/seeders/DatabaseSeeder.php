<?php

namespace Database\Seeders;

use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Member Default
        $admin = User::updateOrCreate(
            ['email' => 'admin@rentalmobilmalang.id'],
            [
                'name' => 'Admin Rental Mobil Malang',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'job_title' => 'Administrator Utama',
                'phone' => '0812-3456-7890',
                'bio' => 'Pengelola platform edukasi, studi kasus otomotif, dan redaksi Rental Mobil Malang.',
                'preferences' => [
                    'email_notifications' => true,
                    'weekly_digest' => true,
                    'items_per_page' => 10,
                ],
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembaca@rentalmobilmalang.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'member',
                'job_title' => 'Pembaca Terdaftar',
                'phone' => '0813-9876-5432',
                'email_verified_at' => now(),
            ]
        );

        // 2. Kategori
        $categoriesData = [
            ['name' => 'MPV / Keluarga', 'slug' => 'mpv-keluarga', 'type' => 'case_study', 'description' => 'Analisis mendalam mobil keluarga 7-penumpang untuk perjalanan dalam kota maupun luar kota.', 'color' => 'blue'],
            ['name' => 'City Car', 'slug' => 'city-car', 'type' => 'case_study', 'description' => 'Studi kasus kendaraan kompak yang lincah, hemat bahan bakar, dan ekonomis di area perkotaan.', 'color' => 'emerald'],
            ['name' => 'SUV', 'slug' => 'suv', 'type' => 'case_study', 'description' => 'Bedah performa dan ketangguhan SUV untuk medan menanjak, wisata alam, dan jalur pegunungan.', 'color' => 'amber'],
            ['name' => 'EV / Hybrid', 'slug' => 'ev-hybrid', 'type' => 'case_study', 'description' => 'Kajian teknologi elektrifikasi, efisiensi baterai, dan sistem penggerak masa depan.', 'color' => 'indigo'],
            ['name' => 'Berita Industri', 'slug' => 'berita-industri', 'type' => 'post', 'description' => 'Kabar terkini seputar industri otomotif nasional, peluncuran model, dan infrastruktur transportasi.', 'color' => 'sky'],
            ['name' => 'Teknologi & Transmisi', 'slug' => 'teknologi-transmisi', 'type' => 'post', 'description' => 'Ulasan teknis mesin, transmisi CVT/AT, sistem keselamatan aktif, dan inovasi powertrain.', 'color' => 'violet'],
            ['name' => 'Tips Perawatan', 'slug' => 'tips-perawatan', 'type' => 'post', 'description' => 'Panduan praktis merawat mesin, kaki-kaki, transmisi, dan efisiensi kendaraan sehari-hari.', 'color' => 'teal'],
            ['name' => 'Panduan Perjalanan Malang', 'slug' => 'panduan-perjalanan-malang', 'type' => 'post', 'description' => 'Rekomendasi pemilihan kendaraan dan persiapan rute wisata Malang, Batu, dan Bromo.', 'color' => 'blue'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Tag
        $tagsData = [
            ['name' => 'Hybrid', 'slug' => 'hybrid'],
            ['name' => 'CVT', 'slug' => 'cvt'],
            ['name' => 'Efisiensi BBM', 'slug' => 'efisiensi-bbm'],
            ['name' => 'SUV Diesel', 'slug' => 'suv-diesel'],
            ['name' => 'Mobil Keluarga', 'slug' => 'mobil-keluarga'],
            ['name' => 'City Car', 'slug' => 'city-car'],
            ['name' => 'Mobil Listrik', 'slug' => 'mobil-listrik'],
            ['name' => 'Rute Bromo & Batu', 'slug' => 'rute-bromo-batu'],
            ['name' => 'Perawatan Mesin', 'slug' => 'perawatan-mesin'],
            ['name' => 'Keselamatan', 'slug' => 'keselamatan'],
        ];

        $tags = [];
        foreach ($tagsData as $tag) {
            $tags[$tag['slug']] = Tag::updateOrCreate(['slug' => $tag['slug']], $tag);
        }

        // 4. Studi Kasus Mobil
        $caseStudiesData = [
            [
                'category_id' => $categories['mpv-keluarga']->id,
                'user_id' => $admin->id,
                'name' => 'Toyota Innova Zenix',
                'slug' => 'toyota-innova-zenix',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => 'e-CVT / CVT 10-Speed',
                'capacity' => '7 Penumpang',
                'engine' => '2.0L M20A-FXS 4-Silinder Hybrid',
                'fuel_type' => 'Hybrid / Bensin',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.9,
                'read_time' => 8,
                'summary' => 'Transformasi besar MPV legendaris Indonesia dari sasis ladder frame ke platform monokok TNGA-C dengan sistem Toyota Hybrid System generasi ke-5 yang sangat senyap dan irit bahan bakar.',
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'history_founding' => 'Toyota Motor Corporation didirikan oleh Kiichiro Toyoda pada tahun 1937 di Aichi, Jepang, berangkat dari visi memproduksi kendaraan penumpang andal dengan sistem manufaktur efisien yang kini dikenal sebagai Toyota Production System (TPS). Di Indonesia, seri Kijang mulai mengaspal sejak 1977 sebagai kendaraan niaga serbaguna hingga berevolusi menjadi standar MPV keluarga nasional.',
                'history_evolution' => 'Innova Zenix merupakan generasi ketujuh dari keluarga Kijang di Indonesia yang dirilis pada akhir 2022. Perubahan paling revolusioner terjadi pada arsitektur kendaraan: meninggalkan sasis tangga (ladder frame) dan penggerak roda belakang (RWD), beralih ke platform global TNGA-C (monokok) berpenggerak roda depan (FWD) serta menghadirkan varian Hybrid untuk pertama kalinya.',
                'tech_transmission' => 'Menggunakan transmisi e-CVT (Electronically Controlled Continuously Variable Transmission) pada varian Hybrid dan Direct Shift-CVT dengan 10-speed sequential shift pada varian bensin. Perpindahan tenaga terasa sangat linear tanpa hentakan, ideal untuk kemacetan Kota Malang maupun tanjakan halus menuju Kota Batu.',
                'tech_engine' => 'Mesin berkode M20A-FXS berkapasitas 1.987 cc 4-silinder DOHC Dual VVT-i menghasilkan tenaga 152 PS yang dipadukan motor listrik bertenaga 113 PS, menciptakan tenaga gabungan 186 PS dengan torsi instan motor listrik 206 Nm sejak putaran rendah.',
                'tech_fuel' => 'Dalam pengujian rute kombinasi perkotaan Malang–Batu dan tol Pandaan, varian Hybrid mampu mencatat konsumsi 19–22 km/liter, hampir dua kali lebih hemat dibandingkan generasi mesin bensin 2.0L sebelumnya yang berada di kisaran 10–12 km/liter.',
                'tech_chassis' => 'Platform monokok TNGA-C menurunkan pusat gravitasi kendaraan sekaligus meningkatkan rigiditas bodi secara signifikan. Suspensi depan MacPherson Strut dan belakang Torsion Beam memberikan peredaman jauh lebih stabil dengan minim gejala limbung (body roll) di tikungan cepat.',
                'pros' => [
                    'Efisiensi bahan bakar sangat tinggi pada varian Hybrid (hingga 20+ km/liter di rute kombinasi).',
                    'Kabin sangat lega, senyap, dan nyaman berkat platform monokok TNGA-C serta opsi captain seat.',
                    'Torsi motor listrik instan membantu akselerasi mulus di jalur menanjak tanpa mesin meraung keras.',
                    'Fitur keselamatan aktif Toyota Safety Sense (TSS) 3.0 lengkap pada tipe Q.',
                    'Nilai jual kembali kuat dengan jaringan bengkel resmi tersebar luas di Malang Raya.',
                ],
                'cons' => [
                    'Penggerak roda depan (FWD) memerlukan manajemen traksi lebih cermat saat tanjakan ekstrem licin dengan muatan penuh.',
                    'Harga pembelian awal varian Hybrid relatif tinggi dibandingkan MPV menengah konvensional.',
                    'Dimensi bodi cukup panjang (4.755 mm) sehingga perlu adaptasi saat parkir di gang sempit perkotaan.',
                    'Tidak lagi tersedia pilihan mesin diesel bagi konsumen yang terbiasa dengan karakter torsi diesel.',
                ],
                'conclusion' => 'Toyota Innova Zenix membuktikan bahwa peralihan menuju arsitektur monokok dan elektrifikasi hybrid mampu mengangkat kenyamanan serta efisiensi MPV keluarga ke level baru. Untuk kebutuhan mobilitas keluarga, perjalanan bisnis, maupun pariwisata jarak jauh di Malang Raya, Zenix Hybrid menjadi tolok ukur terbaik di kelasnya.',
                'featured_image' => 'images/cars/innova-zenix.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 1842,
                'published_at' => Carbon::now()->subDays(18),
                'tags' => ['hybrid', 'cvt', 'mobil-keluarga', 'efisiensi-bbm'],
            ],
            [
                'category_id' => $categories['city-car']->id,
                'user_id' => $admin->id,
                'name' => 'Honda Brio',
                'slug' => 'honda-brio',
                'brand' => 'Honda',
                'segment' => 'City Car',
                'transmission' => 'CVT Earth Dreams / 5-MT',
                'capacity' => '5 Penumpang',
                'engine' => '1.2L SOHC i-VTEC 4-Silinder',
                'fuel_type' => 'Bensin (RON 92)',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.7,
                'read_time' => 6,
                'summary' => 'Raja segmen city car dan LCGC Indonesia yang unggul dalam kelincahan manuver perkotaan, performa mesin 4-silinder responsif, serta biaya operasional paling ramah kantong.',
                'founder' => 'Soichiro Honda',
                'founded_year' => '1948',
                'history_founding' => 'Honda Motor Co., Ltd. didirikan oleh insinyur visioner Soichiro Honda pada tahun 1948 di Hamamatsu, Jepang. Filosofi "Man Maximum, Machine Minimum" menjadi DNA desain Honda dalam memaksimalkan ruang kabin di dalam dimensi bodi kompak, sembari mempertahankan karakter pengendalian yang menyenangkan (fun to drive).',
                'history_evolution' => 'Honda Brio pertama kali masuk pasar Indonesia pada 2012 dan melompat popularitasnya sejak hadirnya generasi kedua pada 2018 yang memanjangkan wheelbase sebesar 60 mm. Pembaruan desain gril, lampu LED pada varian RS, serta ruang bagasi yang lebih praktis menjadikannya mobil perkotaan terlaris selama bertahun-tahun.',
                'tech_transmission' => 'Transmisi CVT berteknologi Earth Dreams Technology dari Honda dirancang khusus untuk menjaga putaran mesin tetap optimal antara responsivitas dan penghematan BBM. Tersedia mode S (Sport) dan L (Low) untuk kebutuhan menyalip atau engine brake di turunan curam.',
                'tech_engine' => 'Mengandalkan mesin 1.199 cc 4-silinder SOHC 16-katup i-VTEC bertenaga 90 PS pada 6.000 rpm dan torsi puncak 110 Nm pada 4.800 rpm. Konfigurasi 4-silinder membuat getaran mesin jauh lebih halus dibanding pesaing 3-silinder di kelas yang sama.',
                'tech_fuel' => 'Efisiensi bahan bakar menjadi daya tarik utama: mampu meraih 16–18 km/liter di lalu lintas padat Kota Malang dan mencapai 21–23 km/liter saat melaju konstan di jalan tol luar kota.',
                'tech_chassis' => 'Bodi ringan dengan radius putar hanya 4,5–4,6 meter menjadikannya sangat lincah di area kampus, pusat kota, maupun jalan sempit. Suspensi depan MacPherson Strut dan belakang H-Shape Torsion Beam disetel agak firm pada varian RS demi kestabilan di kecepatan menengah.',
                'pros' => [
                    'Mesin 1.2L 4-silinder i-VTEC paling bertenaga dan halus getarannya di segmen city car.',
                    'Radius putar kecil dan dimensi ringkas sangat praktis untuk lalu lintas padat serta parkir sempit.',
                    'Konsumsi BBM sangat ekonomis dan biaya servis berkala maupun suku cadang terjangkau.',
                    'Karakter setir presisi memberikan pengalaman berkendara lincah dan percaya diri.',
                ],
                'cons' => [
                    'Kapasitas bagasi terbatas bila seluruh 5 kursi penumpang terisi beserta koper besar.',
                    'Peredaman suara kabin (NVH) dari jalan kasar masih terasa pada kecepatan di atas 90 km/jam.',
                    'Ground clearance 165 mm kurang ideal untuk jalur berlubang dalam atau genangan air tinggi.',
                ],
                'conclusion' => 'Honda Brio adalah pilihan rasional sekaligus menyenangkan bagi pelajar, profesional muda, maupun wisatawan pasangan di Malang Raya. Kombinasi mesin 4-silinder yang bertenaga, efisiensi bahan bakar tinggi, dan kelincahan manuver menjadikannya standar emas di kelas city car.',
                'featured_image' => 'images/cars/honda-brio.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 1564,
                'published_at' => Carbon::now()->subDays(14),
                'tags' => ['city-car', 'cvt', 'efisiensi-bbm', 'perawatan-mesin'],
            ],
            [
                'category_id' => $categories['suv']->id,
                'user_id' => $admin->id,
                'name' => 'Mitsubishi Pajero Sport',
                'slug' => 'mitsubishi-pajero-sport',
                'brand' => 'Mitsubishi Motors',
                'segment' => 'SUV',
                'transmission' => '8-Speed Automatic',
                'capacity' => '7 Penumpang',
                'engine' => '2.4L MIVEC Turbo Diesel (4N15)',
                'fuel_type' => 'Diesel (Dexlite / Pertamina Dex)',
                'drivetrain' => 'RWD 4x2 / Super Select 4WD-II',
                'rating' => 4.8,
                'read_time' => 9,
                'summary' => 'SUV ladder frame bertenaga turbo diesel dengan transmisi otomatis 8-percepatan yang tangguh melibas tanjakan curam, medan wisata pegunungan, dan perjalanan lintas provinsi.',
                'founder' => 'Yataro Iwasaki',
                'founded_year' => '1870',
                'history_founding' => 'Cikal bakal konglomerasi Mitsubishi dimulai oleh Yataro Iwasaki pada tahun 1870 sebelum merintis kendaraan penumpang pertama Jepang, Mitsubishi Model A, pada 1917. Reputasi ketangguhan SUV Mitsubishi mendunia lewat dominasi legendaris di ajang Reli Dakar selama puluhan tahun.',
                'history_evolution' => 'Pajero Sport hadir pertama kali pada 1996 sebagai SUV berbasis platform pickup yang memadukan durabilitas off-road dengan kenyamanan kabin modern. Generasi ketiga dengan bahasa desain Dynamic Shield terus disempurnakan melalui transmisi 8-speed AT, panel instrumen digital, serta fitur keselamatan Forward Collision Mitigation.',
                'tech_transmission' => 'Mengusung transmisi otomatis 8-percepatan (8-Speed AT) dengan rasio gigi rapat dan dilengkapi paddle shifter pada varian Dakar. Gigi rendah yang kuat membantu akselerasi menanjak, sementara gigi 7–8 menjaga putaran mesin rendah saat melaju santai di jalan tol.',
                'tech_engine' => 'Unit mesin 4N15 2.442 cc 4-silinder MIVEC Turbocharged & Intercooled dengan blok aluminium menghasilkan tenaga 181 PS pada 3.500 rpm dan torsi raksasa 430 Nm pada 2.500 rpm.',
                'tech_fuel' => 'Meski berbobot lebih dari 1,9 ton, efisiensi mesin diesel common-rail modernnya tetap impresif di angka 11–13 km/liter rute dalam kota dan 14–16 km/liter rute tol luar kota dengan bahan bakar diesel rendah sulfur.',
                'tech_chassis' => 'Konstruksi rangka tangga (ladder frame) berpadu ground clearance 218 mm memberikan ketahanan tinggi terhadap jalan rusak dan kontur pegunungan. Suspensi depan Double Wishbone dan belakang 3-Link Coil Spring menjaga keseimbangan antara daya tahan beban dan kenyamanan.',
                'pros' => [
                    'Torsi mesin turbo diesel 430 Nm sangat bertenaga untuk tanjakan curam jalur Bromo, Pujon, dan Cangar.',
                    'Transmisi otomatis 8-percepatan responsif dan menjaga putaran mesin tetap efisien di kecepatan tinggi.',
                    'Ground clearance tinggi (218 mm) serta sasis ladder frame tangguh menghadapi berbagai kondisi jalan.',
                    'Posisi duduk commanding dengan visibilitas luas dan tampilan eksterior berwibawa.',
                ],
                'cons' => [
                    'Karakter suspensi ladder frame sedikit lebih mengayun pada jalan bergelombang dibanding SUV monokok.',
                    'Ruang kaki baris ketiga lebih cocok untuk penumpang anak-anak atau perjalanan jarak menengah.',
                    'Membutuhkan bahan bakar diesel berkualitas (Cetane 51+) agar sistem injektor dan DPF tetap optimal.',
                ],
                'conclusion' => 'Mitsubishi Pajero Sport merupakan jawaban ideal bagi pengemudi yang membutuhkan perpaduan performa torsi besar, durabilitas rangka tangga, dan prestise SUV premium. Ketangguhannya sangat relevan untuk eksplorasi rute dataran tinggi Jawa Timur.',
                'featured_image' => 'images/cars/pajero-sport.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 1690,
                'published_at' => Carbon::now()->subDays(10),
                'tags' => ['suv-diesel', 'rute-bromo-batu', 'keselamatan'],
            ],
            [
                'category_id' => $categories['ev-hybrid']->id,
                'user_id' => $admin->id,
                'name' => 'Hyundai Ioniq 5',
                'slug' => 'hyundai-ioniq-5',
                'brand' => 'Hyundai',
                'segment' => 'EV / Hybrid',
                'transmission' => 'Single-Speed Reduction Gear',
                'capacity' => '5 Penumpang',
                'engine' => 'Motor Listrik Sinkron Magnet Permanen (160 kW)',
                'fuel_type' => 'Listrik Murni (BEV 72,6 kWh)',
                'drivetrain' => 'RWD (Penggerak Roda Belakang)',
                'rating' => 4.8,
                'read_time' => 8,
                'summary' => 'Pelopor kendaraan listrik murni (BEV) rakitan lokal berarsitektur 800V yang menawarkan pengisian daya ultra-cepat, kabin futuristik berlantai rata, dan biaya energi super hemat.',
                'founder' => 'Chung Ju-yung',
                'founded_year' => '1967',
                'history_founding' => 'Hyundai Motor Company didirikan oleh Chung Ju-yung pada tahun 1967 di Seoul, Korea Selatan. Berawal dari perakitan berlisensi, Hyundai berkembang menjadi salah satu produsen otomotif paling inovatif di dunia melalui investasi besar pada platform kendaraan listrik khusus E-GMP.',
                'history_evolution' => 'Ioniq 5 menandai era baru sub-merek kendaraan listrik murni Hyundai yang terinspirasi oleh desain retro-futuristik Hyundai Pony 1975. Dirakit secara lokal di Cikarang sejak 2022, Ioniq 5 menjadi tonggak penting percepatan adopsi mobil listrik di Indonesia dengan fitur unik Vehicle-to-Load (V2L).',
                'tech_transmission' => 'Sebagai kendaraan listrik murni, Ioniq 5 memakai transmisi single-speed reduction gear tanpa pergantian rasio mekanis. Tersedia paddle shifter untuk mengatur tingkat regenerative braking hingga mode i-Pedal (one-pedal driving) yang sangat membantu di turunan pegunungan.',
                'tech_engine' => 'Varian Long Range mengusung motor listrik belakang berdaya 217 PS (160 kW) dengan torsi instan 350 Nm. Akselerasi 0–100 km/jam dicapai dalam 7,4 detik dengan kesenyapan kabin yang luar biasa.',
                'tech_fuel' => 'Baterai 72,6 kWh mampu menempuh jarak hingga 451–481 km (WLTP) dalam sekali pengisian penuh. Biaya pengisian daya listrik di rumah berkisar Rp 120.000–Rp 135.000 untuk penuh, setara seperempat biaya BBM mobil konvensional.',
                'tech_chassis' => 'Platform khusus E-GMP menempatkan paket baterai merata di bawah lantai sehingga pusat gravitasi sangat rendah dan distribusi bobot seimbang. Wheelbase ekstrem sepanjang 3.000 mm menciptakan kelapangan ruang kaki layaknya sedan mewah.',
                'pros' => [
                    'Nol emisi gas buang dengan biaya energi listrik dan perawatan rutin jauh lebih rendah dari mobil bensin.',
                    'Mendukung arsitektur pengisian ultra-cepat 800V (10% ke 80% dalam sekitar 18 menit pada charger 350 kW).',
                    'Fitur Vehicle-to-Load (V2L) hingga 3,6 kW dapat menyuplai daya perangkat elektronik saat berkemah atau darurat.',
                    'Kabin sangat lega berlantai rata dengan konsol tengah geser (Universal Island).',
                ],
                'cons' => [
                    'Perlu perencanaan rute pengisian SPKLU jika melakukan perjalanan jarak jauh di luar koridor tol utama.',
                    'Lebar bodi 1.890 mm terasa cukup lebar saat berpapasan di jalan arteri sempit.',
                    'Harga unit baru berada di segmen menengah-atas sehingga investasi awal lebih besar.',
                ],
                'conclusion' => 'Hyundai Ioniq 5 menunjukkan kematangan teknologi kendaraan listrik modern yang tidak hanya ramah lingkungan, tetapi juga unggul dalam kenyamanan, performa akselerasi, serta kepraktisan fitur pintar untuk mobilitas masa depan di Indonesia.',
                'featured_image' => 'images/cars/ioniq-5.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'is_featured' => true,
                'status' => 'published',
                'views_count' => 1215,
                'published_at' => Carbon::now()->subDays(6),
                'tags' => ['mobil-listrik', 'efisiensi-bbm', 'keselamatan'],
            ],
        ];

        $caseStudies = [];
        foreach ($caseStudiesData as $item) {
            $tagSlugs = $item['tags'];
            unset($item['tags']);
            $cs = CarCaseStudy::updateOrCreate(['slug' => $item['slug']], $item);
            $cs->tags()->sync(collect($tagSlugs)->map(fn ($s) => $tags[$s]->id)->all());
            $caseStudies[] = $cs;
        }

        // 5. Berita & Artikel
        $postsData = [
            // 3 Berita Terbaru
            [
                'category_id' => $categories['berita-industri']->id,
                'user_id' => $admin->id,
                'type' => 'news',
                'title' => 'Tren Kendaraan Hybrid Meningkat Pesat di Kawasan Wisata Malang Raya 2026',
                'slug' => 'tren-kendaraan-hybrid-malang-raya-2026',
                'excerpt' => 'Permintaan edukasi dan penggunaan MPV serta SUV hybrid di jalur wisata Malang–Batu tumbuh signifikan seiring kesadaran efisiensi BBM dan kenyamanan kabin.',
                'content' => '<p>Pertumbuhan kendaraan elektrifikasi berjenis <strong>Hybrid Electric Vehicle (HEV)</strong> di wilayah Jawa Timur, khususnya Malang Raya, menunjukkan lonjakan signifikan sepanjang tahun ini. Kombinasi jalur perkotaan yang padat dan kontur perbukitan menuju Kota Batu membuat karakteristik torsi motor listrik sangat diminati pengendara.</p><h3>Efisiensi Nyata di Rute Tanjakan</h3><p>Berdasarkan catatan pengamatan lapangan tim edukasi Rental Mobil Malang, sistem regenerative braking pada mobil hybrid mampu memulihkan energi baterai secara efektif ketika menuruni rute Selecta, Pujon, maupun jalur Cangar. Energi tersebut kemudian dimanfaatkan kembali untuk membantu dorongan mesin bensin saat menanjak.</p><blockquote>"Kendaraan hybrid menjadi jembatan paling realistis bagi keluarga Indonesia yang menginginkan penghematan bahan bakar hingga 45% tanpa kekhawatiran mencari stasiun pengisian daya."</blockquote><p>Selain faktor efisiensi, tingkat kesenyapan kabin dan berkurangnya getaran mesin saat berhenti di kemacetan turut meningkatkan kenyamanan penumpang dalam perjalanan wisata berdurasi panjang.</p>',
                'featured_image' => 'images/cars/innova-zenix.jpg',
                'author_name' => 'Redaksi Berita Otomotif',
                'read_time' => 4,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 642,
                'published_at' => Carbon::now()->subDays(2),
                'tags' => ['hybrid', 'efisiensi-bbm', 'rute-bromo-batu'],
            ],
            [
                'category_id' => $categories['berita-industri']->id,
                'user_id' => $admin->id,
                'type' => 'news',
                'title' => 'Infrastruktur SPKLU Jalur Tol Pandaan–Malang Kini Makin Lengkap untuk Pengguna EV',
                'slug' => 'infrastruktur-spklu-tol-pandaan-malang-ev',
                'excerpt' => 'Penambahan unit DC Fast Charging di rest area strategis dan pusat Kota Malang membuat perjalanan jarak jauh dengan mobil listrik semakin praktis dan bebas cemas.',
                'content' => '<p>Ekosistem kendaraan listrik di koridor Surabaya–Malang terus diperkuat dengan hadirnya stasiun pengisian kendaraan listrik umum (SPKLU) berkapasitas <strong>DC Fast Charging 50 kW hingga 200 kW</strong> di titik-titik rest area utama Tol Pandaan–Malang serta area parkir hotel berbintang di Kota Batu.</p><h3>Waktu Pengisian Semakin Singkat</h3><p>Dengan fasilitas fast charging, pengguna mobil listrik seperti Hyundai Ioniq 5 dapat mengisi daya dari 20% menuju 80% hanya dalam rentang waktu 25–35 menit — cukup berbarengan dengan waktu istirahat minum kopi di rest area.</p><ul><li>Rest Area KM 66A & 66B Pandaan–Malang telah mendukung konektor CCS2.</li><li>Ketersediaan titik pengisian di pusat Kota Malang dan kawasan Alun-Alun Batu terus bertambah.</li><li>Integrasi pemantauan ketersediaan charger secara real-time memudahkan perencanaan rute.</li></ul><p>Kemajuan ini diprediksi mendorong lebih banyak wisatawan dari Surabaya dan luar kota membawa kendaraan listrik menuju destinasi unggulan Malang Raya.</p>',
                'featured_image' => 'images/cars/ioniq-5.jpg',
                'author_name' => 'Redaksi Berita Otomotif',
                'read_time' => 5,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 518,
                'published_at' => Carbon::now()->subDays(5),
                'tags' => ['mobil-listrik', 'rute-bromo-batu'],
            ],
            [
                'category_id' => $categories['teknologi-transmisi']->id,
                'user_id' => $admin->id,
                'type' => 'news',
                'title' => 'Pembaruan Teknologi Transmisi CVT dan 8-Speed AT: Mana yang Lebih Unggul di Tanjakan?',
                'slug' => 'teknologi-transmisi-cvt-vs-8-speed-at-tanjakan',
                'excerpt' => 'Pabrikan otomotif modern terus menyempurnakan kontrol elektronik transmisi otomatis. Simak perbandingan karakteristik CVT sabuk baja melawan AT konvensional 8-percepatan.',
                'content' => '<p>Perdebatan mengenai keandalan transmisi <strong>CVT (Continuously Variable Transmission)</strong> dibandingkan transmisi otomatis konvensional dengan torque converter masih menjadi topik hangat bagi calon pengguna kendaraan di wilayah pegunungan.</p><h3>Keunggulan Generasi Terbaru CVT</h3><p>CVT modern seperti Direct Shift-CVT kini menyematkan <em>launch gear</em> mekanis pada kecepatan rendah sehingga akselerasi awal dari posisi diam di tanjakan jauh lebih sigap dan mengurangi beban gesek pada sabuk baja.</p><h3>Keandalan 8-Speed Automatic</h3><p>Sementara itu, transmisi 8-Speed AT yang banyak dipasang pada SUV diesel ladder frame tetap menawarkan daya tahan torsi raksasa di atas 400 Nm serta respons <em>engine brake</em> yang sangat tegas saat menuruni jalur curam.</p><p>Kesimpulannya, pemilihan transmisi sangat bergantung pada beban angkut rutin, jenis medan yang dilalui, serta disiplin perawatan pelumas transmisi sesuai jadwal pabrikan.</p>',
                'featured_image' => 'images/posts/engine-tech.jpg',
                'author_name' => 'Tim Teknis Otomotif',
                'read_time' => 6,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 785,
                'published_at' => Carbon::now()->subDays(8),
                'tags' => ['cvt', 'suv-diesel', 'perawatan-mesin'],
            ],

            // 3 Artikel & Tips Otomotif (Published)
            [
                'category_id' => $categories['panduan-perjalanan-malang']->id,
                'user_id' => $admin->id,
                'type' => 'article',
                'title' => 'Panduan Lengkap Memilih Mobil Keluarga untuk Rute Pegunungan Batu & Bromo',
                'slug' => 'panduan-memilih-mobil-keluarga-rute-batu-bromo',
                'excerpt' => 'Pelajari faktor krusial seperti torsi putaran bawah, sistem pengereman, ground clearance, dan rasio transmisi sebelum membawa keluarga melintasi jalur dataran tinggi.',
                'content' => '<p>Berwisata ke kawasan pegunungan seperti Kota Batu, Pujon, hingga gerbang Taman Nasional Bromo Tengger Semeru memiliki karakter jalan yang jauh berbeda dibanding rute datar perkotaan. Tanjakan panjang dengan kemiringan curam dan turunan berkelok menuntut kesiapan kendaraan sekaligus teknik berkendara yang tepat.</p><h3>1. Perhatikan Torsi Putaran Bawah</h3><p>Saat membawa 6–7 penumpang beserta barang bawaan, torsi pada putaran mesin 1.500–3.000 rpm jauh lebih menentukan dibanding sekadar angka tenaga puncak. MPV Hybrid atau SUV Turbo Diesel memberikan dorongan awal yang sangat meyakinkan.</p><h3>2. Pastikan Sistem Pengereman & Engine Brake Optimal</h3><p>Jangan pernah mengandalkan pedal rem semata saat menuruni jalur panjang seperti Cangar atau Coban Rondo. Pindahkan tuas transmisi ke posisi rendah (L, S, atau mode manual M1/M2) agar putaran mesin membantu menahan laju kendaraan dan mencegah fenomena <em>brake fade</em>.</p><h3>3. Cek Kondisi Ban dan Tekanan Angin</h3><p>Alur ban minimal 3 mm dan tekanan angin sesuai rekomendasi pabrikan sangat penting untuk menjaga daya cengkeram di aspal basah atau berkabut.</p>',
                'featured_image' => 'images/posts/malang-road.jpg',
                'author_name' => 'Edukasi Rental Mobil Malang',
                'read_time' => 7,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 912,
                'published_at' => Carbon::now()->subDays(3),
                'tags' => ['mobil-keluarga', 'rute-bromo-batu', 'keselamatan'],
            ],
            [
                'category_id' => $categories['tips-perawatan']->id,
                'user_id' => $admin->id,
                'type' => 'article',
                'title' => 'Cara Merawat Transmisi Matik CVT Agar Tetap Halus dan Awet Hingga 200.000 KM',
                'slug' => 'cara-merawat-transmisi-matik-cvt-awet',
                'excerpt' => 'Kebiasaan mengemudi sederhana dan jadwal penggantian oli CVTF yang disiplin menjadi kunci utama mencegah keausan dini sabuk baja transmisi CVT.',
                'content' => '<p>Transmisi CVT sangat digemari karena perpindahan tenaganya yang mulus dan efisien bahan bakar. Namun, komponen <em>steel belt</em> dan <em>pulley</em> di dalamnya memerlukan perlakuan yang tepat agar usia pakainya bisa melampaui 200.000 kilometer tanpa kendala berarti.</p><h3>Jadwal Penggantian Oli CVTF</h3><p>Ganti oli transmisi khusus CVT (CVTF) setiap <strong>40.000 km atau 2 tahun sekali</strong> — bahkan lebih cepat (30.000 km) jika mobil sering menghadapi kemacetan parah atau rute menanjak. Pastikan menggunakan spesifikasi fluida asli sesuai rekomendasi buku manual pabrikan.</p><h3>Hindari Kebiasaan Merusak CVT</h3><ul><li>Hindari menginjak pedal gas secara mendadak (kickdown ekstrem) dari posisi diam di tanjakan curam.</li><li>Pastikan kendaraan benar-benar berhenti total sebelum memindahkan tuas antara D, R, dan P.</li><li>Gunakan posisi N (Netral) dan tarik rem tangan ketika berhenti di lampu merah lebih dari 30 detik.</li></ul><p>Dengan disiplin perawatan sederhana ini, transmisi CVT akan tetap senyap, responsif, dan bebas biaya perbaikan besar.</p>',
                'featured_image' => 'images/posts/engine-tech.jpg',
                'author_name' => 'Tim Teknis Otomotif',
                'read_time' => 6,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 834,
                'published_at' => Carbon::now()->subDays(7),
                'tags' => ['cvt', 'perawatan-mesin', 'efisiensi-bbm'],
            ],
            [
                'category_id' => $categories['tips-perawatan']->id,
                'user_id' => $admin->id,
                'type' => 'article',
                'title' => 'Perbandingan Biaya Operasional City Car Bensin vs MPV Hybrid untuk Pemakaian Harian',
                'slug' => 'perbandingan-biaya-operasional-city-car-vs-mpv-hybrid',
                'excerpt' => 'Simulasi realistis pengeluaran bahan bakar, servis berkala, dan kapasitas angkut antara city car kompak 1.2L melawan MPV hybrid modern.',
                'content' => '<p>Banyak pengemudi bimbang saat membandingkan biaya kepemilikan harian antara city car kompak bermesin 1.2L dengan MPV Hybrid berkapasitas 7 penumpang. Melalui studi simulasi jarak tempuh 1.500 km per bulan di area Malang Raya, kami merangkum temuan utamanya.</p><h3>Komparasi Konsumsi Bahan Bakar</h3><p>City car seperti Honda Brio rata-rata menempuh 17 km/liter di lalu lintas perkotaan, membutuhkan sekitar 88 liter bensin per bulan. Menariknya, MPV Hybrid modern seperti Innova Zenix mampu mencapai 20 km/liter (sekitar 75 liter per bulan) meskipun bobot dan kapasitas penumpangnya jauh lebih besar.</p><h3>Biaya Perawatan & Pajak</h3><p>City car tetap unggul pada biaya perawatan ban, pajak tahunan (PKB), serta harga pembelian awal yang lebih terjangkau. Sementara MPV Hybrid memberikan efisiensi per-penumpang yang luar biasa bagi keluarga besar atau operasional bisnis yang rutin mengangkut 5–7 orang.</p>',
                'featured_image' => 'images/cars/honda-brio.jpg',
                'author_name' => 'Edukasi Rental Mobil Malang',
                'read_time' => 5,
                'status' => 'published',
                'show_on_home' => true,
                'views_count' => 704,
                'published_at' => Carbon::now()->subDays(11),
                'tags' => ['city-car', 'hybrid', 'efisiensi-bbm'],
            ],

            // 1 Draft Article for Admin Demo
            [
                'category_id' => $categories['teknologi-transmisi']->id,
                'user_id' => $admin->id,
                'type' => 'article',
                'title' => 'Analisis Suspensi Independen vs Ladder Frame pada Jalan Berkontur Jawa Timur',
                'slug' => 'analisis-suspensi-independen-vs-ladder-frame',
                'excerpt' => 'Draf kajian teknis perbandingan kestabilan bodi, artikulasi roda, dan kenyamanan penumpang antara konstruksi monokok independen dan rangka tangga.',
                'content' => '<p>Artikel ini sedang dalam tahap penyusunan data uji suspensi lapangan pada beberapa ruas jalan berkontur di Malang Selatan dan jalur lingkar barat Batu.</p>',
                'featured_image' => 'images/cars/pajero-sport.jpg',
                'author_name' => 'Tim Teknis Otomotif',
                'read_time' => 8,
                'status' => 'draft',
                'show_on_home' => false,
                'views_count' => 0,
                'published_at' => null,
                'tags' => ['suv-diesel', 'keselamatan'],
            ],
        ];

        $posts = [];
        foreach ($postsData as $item) {
            $tagSlugs = $item['tags'];
            unset($item['tags']);
            $post = Post::updateOrCreate(['slug' => $item['slug']], $item);
            $post->tags()->sync(collect($tagSlugs)->map(fn ($s) => $tags[$s]->id)->all());
            $posts[] = $post;
        }

        // 6. Pesan Kontak Awal
        if (ContactMessage::count() === 0) {
            ContactMessage::insert([
                [
                    'full_name' => 'Ahmad Fauzi',
                    'whatsapp' => '081234998877',
                    'subject' => 'Pertanyaan Studi Kasus Toyota Innova Zenix',
                    'message' => 'Halo tim Rental Mobil Malang, apakah Innova Zenix Hybrid kuat menanjak ke arah Bromo via Gubugklakah dengan 6 penumpang dewasa?',
                    'is_read' => false,
                    'ip_address' => '127.0.0.1',
                    'created_at' => Carbon::now()->subHours(4),
                    'updated_at' => Carbon::now()->subHours(4),
                ],
                [
                    'full_name' => 'Dina Kartika',
                    'whatsapp' => '085712340987',
                    'subject' => 'Rekomendasi City Car untuk Kota Malang',
                    'message' => 'Terima kasih atas ulasan Honda Brio yang sangat lengkap. Boleh minta saran perbandingan konsumsi BBM Brio CVT vs manual untuk rute kampus?',
                    'is_read' => false,
                    'ip_address' => '127.0.0.1',
                    'created_at' => Carbon::now()->subDays(1),
                    'updated_at' => Carbon::now()->subDays(1),
                ],
                [
                    'full_name' => 'Rizky Pratama',
                    'whatsapp' => '082144556677',
                    'subject' => 'Usulan Studi Kasus Mobil Baru',
                    'message' => 'Sangat terbantu dengan data teknis di web ini! Mohon ke depannya ditambahkan juga studi kasus untuk Mitsubishi Xpander dan Honda HR-V.',
                    'is_read' => true,
                    'ip_address' => '127.0.0.1',
                    'created_at' => Carbon::now()->subDays(3),
                    'updated_at' => Carbon::now()->subDays(2),
                ],
            ]);
        }

        // 7. Data Log Pembaca & Kunjungan Dinamis (untuk grafik Hari Ini, 7 Hari, 30 Hari, 6 Bulan, 1 Tahun)
        if (PageView::count() === 0) {
            $now = Carbon::now();
            $rows = [];
            $viewablePool = [];

            foreach ($caseStudies as $cs) {
                $viewablePool[] = [
                    'type' => CarCaseStudy::class,
                    'id' => $cs->id,
                    'path' => '/studi-kasus/' . $cs->slug,
                    'category_id' => $cs->category_id,
                    'read_seconds' => $cs->read_time * 48,
                ];
            }

            foreach ($posts as $p) {
                if ($p->status === 'published') {
                    $viewablePool[] = [
                        'type' => Post::class,
                        'id' => $p->id,
                        'path' => ($p->type === 'news' ? '/berita/' : '/artikel/') . $p->slug,
                        'category_id' => $p->category_id,
                        'read_seconds' => $p->read_time * 42,
                    ];
                }
            }

            // Hari ini (per jam)
            for ($h = 0; $h <= (int) $now->format('G'); $h++) {
                $count = ($h >= 8 && $h <= 20) ? rand(4, 11) : rand(1, 3);
                for ($i = 0; $i < $count; $i++) {
                    $pick = $viewablePool[array_rand($viewablePool)];
                    $ts = $now->copy()->startOfDay()->addHours($h)->addMinutes(rand(0, 55));
                    $rows[] = [
                        'viewable_type' => $pick['type'],
                        'viewable_id' => $pick['id'],
                        'path' => $pick['path'],
                        'category_id' => $pick['category_id'],
                        'read_seconds' => $pick['read_seconds'] + rand(-40, 80),
                        'ip_address' => '192.168.1.' . rand(2, 250),
                        'user_agent' => 'Mozilla/5.0',
                        'viewed_at' => $ts,
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ];
                }
            }

            // 1 - 30 hari terakhir
            for ($d = 1; $d <= 30; $d++) {
                $dayCount = ($d <= 7) ? rand(18, 36) : rand(10, 26);
                for ($i = 0; $i < $dayCount; $i++) {
                    $pick = $viewablePool[array_rand($viewablePool)];
                    $ts = $now->copy()->subDays($d)->setTime(rand(7, 22), rand(0, 59));
                    $rows[] = [
                        'viewable_type' => $pick['type'],
                        'viewable_id' => $pick['id'],
                        'path' => $pick['path'],
                        'category_id' => $pick['category_id'],
                        'read_seconds' => max(90, $pick['read_seconds'] + rand(-50, 90)),
                        'ip_address' => '10.0.0.' . rand(2, 250),
                        'user_agent' => 'Mozilla/5.0',
                        'viewed_at' => $ts,
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ];
                }
            }

            // 2 - 11 bulan terakhir (distribusi bulanan untuk grafik 6 Bulan & 1 Tahun)
            for ($m = 1; $m <= 11; $m++) {
                $monthCount = rand(45, 95);
                for ($i = 0; $i < $monthCount; $i++) {
                    $pick = $viewablePool[array_rand($viewablePool)];
                    $ts = $now->copy()->subMonths($m)->day(rand(1, 28))->setTime(rand(8, 21), rand(0, 59));
                    $rows[] = [
                        'viewable_type' => $pick['type'],
                        'viewable_id' => $pick['id'],
                        'path' => $pick['path'],
                        'category_id' => $pick['category_id'],
                        'read_seconds' => max(90, $pick['read_seconds'] + rand(-40, 80)),
                        'ip_address' => '172.16.0.' . rand(2, 250),
                        'user_agent' => 'Mozilla/5.0',
                        'viewed_at' => $ts,
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ];
                }
            }

            foreach (array_chunk($rows, 250) as $chunk) {
                PageView::insert($chunk);
            }
        }

        // 8. Seeder 3 Berita & 3 Artikel Otomotif Terpercaya (idempoten)
        $this->call(NewsAndArticleSeeder::class);
    }
}
