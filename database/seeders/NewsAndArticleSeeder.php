<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Support\PublicCache;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class NewsAndArticleSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('role', 'admin')->value('id')
            ?? User::query()->value('id');

        // 1. Pastikan kategori utama tersedia tanpa duplikasi
        $categoriesMap = [
            'city-car' => [
                'name' => 'City Car',
                'type' => 'post',
                'description' => 'Berita dan panduan kendaraan kompak perkotaan yang lincah serta efisien bahan bakar.',
                'color' => 'emerald',
            ],
            'mobil-keluarga-mpv' => [
                'name' => 'Mobil Keluarga (MPV)',
                'type' => 'post',
                'description' => 'Ulasan MPV 7-penumpang untuk mobilitas harian, wisata keluarga, dan perjalanan antarkota.',
                'color' => 'blue',
            ],
            'suv-premium' => [
                'name' => 'SUV & Premium',
                'type' => 'post',
                'description' => 'Informasi dan edukasi SUV tangguh untuk rute luar kota, tanjakan pegunungan, dan kenyamanan kelas atas.',
                'color' => 'amber',
            ],
            'mobil-mewah-luxury' => [
                'name' => 'Mobil Mewah / Luxury',
                'type' => 'post',
                'description' => 'Kajian kendaraan kelas eksekutif, fitur kenyamanan kabin premium, dan standar keselamatan mutakhir.',
                'color' => 'slate',
            ],
        ];

        $categories = [];
        foreach ($categoriesMap as $slug => $attributes) {
            $categories[$slug] = Category::firstOrCreate(
                ['slug' => $slug],
                array_merge($attributes, ['slug' => $slug])
            );
        }

        // 2. Pastikan tag relevan tersedia tanpa duplikasi
        $tagsMap = [
            'innova-zenix-hybrid' => 'Innova Zenix Hybrid',
            'tnga-c' => 'Platform TNGA-C',
            'mpv-keluarga' => 'MPV Keluarga',
            'honda-brio' => 'Honda Brio',
            'city-car' => 'City Car',
            'suv-ladder-frame' => 'SUV Ladder Frame',
            'tanjakan-pegunungan' => 'Tanjakan Pegunungan',
            'panduan-memilih-mobil' => 'Panduan Memilih Mobil',
            'keselamatan' => 'Keselamatan',
            'persiapan-perjalanan-jauh' => 'Persiapan Perjalanan Jauh',
            'perawatan-kendaraan' => 'Perawatan Kendaraan',
            'eco-driving' => 'Eco-Driving',
            'efisiensi-bbm' => 'Efisiensi BBM',
            'malang-raya' => 'Malang Raya',
        ];

        $tags = [];
        foreach ($tagsMap as $slug => $name) {
            $tags[$slug] = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'slug' => $slug]
            );
        }

        // 3. Data 3 Berita Otomotif & 3 Artikel / Tips Otomotif
        $postsData = [
            // === 3 BERITA OTOMOTIF (type = 'news') ===
            [
                'slug' => 'toyota-kijang-innova-zenix-hybrid-mpv-keluarga-indonesia',
                'category_slug' => 'mobil-keluarga-mpv',
                'type' => 'news',
                'title' => 'Toyota Kijang Innova Zenix Hybrid Kian Diminati di Pasar MPV Keluarga Indonesia',
                'excerpt' => 'Kombinasi sistem Toyota Hybrid generasi kelima dan platform monokok TNGA-C menjadikan Innova Zenix Hybrid unggul dalam efisiensi BBM serta kenyamanan rute dalam kota maupun jalur antarkota Malang Raya.',
                'content' => '<p><strong>Toyota Kijang Innova Zenix Hybrid</strong> terus memperkuat posisinya sebagai salah satu MPV keluarga paling diminati di Indonesia. Peralihan dari konstruksi sasis tangga (<em>ladder frame</em>) berpenggerak roda belakang menuju platform monokok <strong>TNGA-C</strong> berpenggerak roda depan membawa perubahan nyata pada stabilitas, kesenyapan kabin, serta efisiensi bahan bakar.</p>'
                    . '<h3>Efisiensi Mesin 2.0L Hybrid di Rute Harian dan Antarkota</h3>'
                    . '<p>Mengusung mesin bensin 2.0L berkode M20A-FXS yang dipadukan motor listrik dan transmisi e-CVT, Innova Zenix Hybrid mampu menyalurkan tenaga gabungan hingga 186 PS dengan respons torsi yang halus sejak putaran bawah. Dalam penggunaan kombinasi lalu lintas padat Kota Malang hingga jalur tol antarkota, konsumsi bahan bakarnya dapat mencapai kisaran 19–22 km/liter tergantung gaya berkendara dan beban muatan.</p>'
                    . '<h3>Kenyamanan Kabin untuk Rute Malang Raya dan Kota Batu</h3>'
                    . '<p>Platform TNGA-C menurunkan titik gravitasi kendaraan sehingga gejala limbung saat melintasi tikungan jalur Malang–Batu berkurang signifikan. Ditambah ruang kaki lega di baris kedua serta fitur keselamatan aktif Toyota Safety Sense (TSS) pada varian tertinggi, model ini menjadi rujukan baru bagi keluarga modern yang mengutamakan efisiensi dan kenyamanan jarak jauh.</p>'
                    . '<blockquote>"Kehadiran teknologi hybrid tanpa perlu pengisian daya eksternal membuat transisi ke kendaraan lebih hemat energi terasa praktis untuk kondisi infrastruktur Indonesia."</blockquote>',
                'featured_image' => 'images/cars/innova-zenix.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'read_time' => 5,
                'views_count' => 428,
                'published_at' => Carbon::now()->subHours(6),
                'tags' => ['innova-zenix-hybrid', 'tnga-c', 'mpv-keluarga', 'efisiensi-bbm', 'malang-raya'],
            ],
            [
                'slug' => 'honda-brio-tetap-jadi-andalan-segmen-city-car-kompak',
                'category_slug' => 'city-car',
                'type' => 'news',
                'title' => 'Honda Brio Pertahankan Dominasi di Segmen City Car dan Hatchback Kompak Perkotaan',
                'excerpt' => 'Berbekal mesin 1.2L 4-silinder i-VTEC yang responsif, konsumsi BBM irit, serta radius putar ringkas, Honda Brio tetap menjadi pilihan favorit untuk mobilitas perkotaan padat dan area parkir terbatas.',
                'content' => '<p>Di tengah ketatnya persaingan segmen mobil kompak, <strong>Honda Brio</strong> tetap menjadi salah satu <em>city car</em> dan hatchback paling konsisten diminati konsumen Indonesia. Keunggulan utamanya terletak pada keseimbangan antara performa mesin, efisiensi bahan bakar, dan kemudahan pengendalian di jalan perkotaan.</p>'
                    . '<h3>Keunggulan Mesin 1.2L 4-Silinder i-VTEC</h3>'
                    . '<p>Berbeda dari sebagian kompetitor di kelas harga serupa yang memakai konfigurasi 3-silinder, Honda Brio mengandalkan mesin 1.199 cc 4-silinder SOHC i-VTEC bertenaga 90 PS dan torsi 110 Nm. Konfigurasi 4-silinder menghasilkan getaran mesin lebih halus saat <em>idle</em> serta akselerasi yang terasa sigap untuk kondisi <em>stop-and-go</em>.</p>'
                    . '<h3>Lincah Bermanuver dan Ekonomis untuk Harian</h3>'
                    . '<ul>'
                    . '<li><strong>Radius putar ringkas (4,5–4,6 meter):</strong> memudahkan putar balik di jalan sempit dan parkir di pusat kota maupun kawasan kampus.</li>'
                    . '<li><strong>Konsumsi BBM efisien:</strong> berkisar 16–18 km/liter untuk rute dalam kota dan dapat melampaui 20 km/liter di jalur tol konstan.</li>'
                    . '<li><strong>Pilihan transmisi fleksibel:</strong> tersedia manual 5-percepatan maupun CVT Earth Dreams Technology yang halus.</li>'
                    . '</ul>'
                    . '<p>Dengan biaya perawatan rutin yang terjangkau dan ketersediaan suku cadang melimpah, Honda Brio terus relevan sebagai kendaraan harian rasional bagi pelajar, pekerja profesional, maupun keluarga muda.</p>',
                'featured_image' => 'images/cars/honda-brio.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'read_time' => 4,
                'views_count' => 385,
                'published_at' => Carbon::now()->subHours(18),
                'tags' => ['honda-brio', 'city-car', 'efisiensi-bbm'],
            ],
            [
                'slug' => 'suv-7-seater-ladder-frame-pilihan-tangguh-jalur-pegunungan',
                'category_slug' => 'suv-premium',
                'type' => 'news',
                'title' => 'SUV 7-Seater Ladder Frame Kian Diandalkan untuk Jalur Luar Kota dan Tanjakan Pegunungan',
                'excerpt' => 'Model SUV rangka tangga seperti Mitsubishi Pajero Sport dan Toyota Fortuner tetap menjadi favorit perjalanan luar kota berkat torsi diesel besar, ground clearance tinggi, dan daya tahan sasis di medan berat.',
                'content' => '<p>Kebutuhan perjalanan luar kota hingga destinasi dataran tinggi membuat segmen <strong>SUV 7-seater berbasis rangka tangga (<em>ladder frame</em>)</strong> seperti Mitsubishi Pajero Sport dan Toyota Fortuner tetap memiliki pangsa pasar yang kuat di Indonesia.</p>'
                    . '<h3>Torsi Mesin Diesel Besar untuk Tanjakan Curam</h3>'
                    . '<p>Mesin turbo diesel <em>common-rail</em> modern pada kelas SUV ini umumnya menyalurkan torsi puncak antara 400 hingga 500 Nm sejak putaran mesin rendah (1.600–2.500 rpm). Karakteristik tersebut memberi dorongan mantap saat membawa 6–7 penumpang melewati tanjakan panjang seperti jalur Pujon, Cangar, maupun akses menuju kawasan Bromo.</p>'
                    . '<h3>Ground Clearance Tinggi dan Ketahanan Sasis</h3>'
                    . '<p>Dengan jarak terendah ke tanah di atas 215 mm serta struktur sasis terpisah dari bodi, SUV <em>ladder frame</em> lebih tahan terhadap benturan permukaan jalan bergelombang, genangan air, maupun jalur semi off-road. Penggunaan transmisi otomatis multi-percepatan (6 hingga 8 percepatan) juga menjaga kestabilan putaran mesin saat melaju di jalan tol lintas provinsi.</p>'
                    . '<blockquote>"Untuk rute kombinasi tol panjang dan jalan pegunungan berkontur ekstrem, kombinasi torsi putaran bawah dan daya tahan kaki-kaki SUV ladder frame masih sulit ditandingi."</blockquote>',
                'featured_image' => 'images/cars/pajero-sport.jpg',
                'author_name' => 'Tim Redaksi Otomotif',
                'read_time' => 5,
                'views_count' => 412,
                'published_at' => Carbon::now()->subDays(1),
                'tags' => ['suv-ladder-frame', 'tanjakan-pegunungan', 'keselamatan', 'malang-raya'],
            ],

            // === 3 ARTIKEL / TIPS OTOMOTIF (type = 'article') ===
            [
                'slug' => 'panduan-memilih-mobil-keluarga-7-seater-kota-dan-pegunungan',
                'category_slug' => 'mobil-keluarga-mpv',
                'type' => 'article',
                'title' => 'Panduan Memilih Mobil Keluarga 7-Seater untuk Rute Dalam Kota dan Tanjakan Pegunungan',
                'excerpt' => 'Pahami perbedaan penggerak FWD vs RWD, kebutuhan torsi putaran bawah, kualitas AC double blower, serta fitur keselamatan penting sebelum menentukan mobil keluarga 7 penumpang.',
                'content' => '<p>Memilih mobil keluarga berkapasitas 7 penumpang tidak cukup hanya melihat tampilan eksterior atau kapasitas kursi. Kondisi jalan Indonesia yang memadukan kemacetan perkotaan dengan rute wisata perbukitan menuntut pertimbangan teknis yang matang.</p>'
                    . '<h3>1. Pahami Karakter Penggerak FWD vs RWD</h3>'
                    . '<p>Mobil berpenggerak roda depan (<strong>FWD</strong>) umumnya menawarkan efisiensi bahan bakar lebih baik, lantai kabin rata, serta bobot lebih ringan untuk rute perkotaan. Sementara itu, penggerak roda belakang (<strong>RWD</strong>) unggul menjaga traksi saat membawa beban penuh di tanjakan curam karena distribusi bobot berpindah ke roda belakang. Namun, mobil FWD modern yang dibekali <em>Traction Control</em> dan <em>Hill Start Assist (HSA)</em> juga tetap andal selama tekanan ban dan teknik berkendara tepat.</p>'
                    . '<h3>2. Cek Torsi Putaran Bawah dan Rasio Transmisi</h3>'
                    . '<p>Saat kabin terisi 6–7 orang beserta bagasi, torsi di rentang 1.500–3.500 rpm jauh lebih terasa manfaatnya dibanding tenaga puncak di rpm tinggi. Pastikan transmisi memiliki mode gigi rendah (L, S, atau manual shift) untuk membantu <em>engine brake</em> di turunan panjang.</p>'
                    . '<h3>3. Kenyamanan Kabin dan AC Double Blower</h3>'
                    . '<p>Sirkulasi udara hingga baris ketiga sangat menentukan kenyamanan penumpang anak maupun lansia. Pastikan mobil memiliki AC <em>double blower</em> dengan kisi-kisi merata, sandaran kursi ergonomis, serta akses keluar-masuk baris ketiga yang praktis.</p>'
                    . '<h3>4. Fitur Keselamatan Aktif dan Pasif Wajib</h3>'
                    . '<ul>'
                    . '<li>Sistem pengereman <strong>ABS + EBD</strong> untuk mencegah roda terkunci saat pengereman mendadak.</li>'
                    . '<li><strong>Vehicle Stability Control (VSC/ESC)</strong> dan <strong>Hill Start Assist (HSA)</strong> untuk stabilitas di tikungan dan tanjakan.</li>'
                    . '<li>Minimal dual airbag depan, sabuk pengaman 3 titik di semua baris, serta pengait ISOFIX untuk kursi bayi.</li>'
                    . '</ul>',
                'featured_image' => 'images/posts/malang-road.jpg',
                'author_name' => 'Tim Edukasi Otomotif',
                'read_time' => 6,
                'views_count' => 465,
                'published_at' => Carbon::now()->subHours(10),
                'tags' => ['mpv-keluarga', 'panduan-memilih-mobil', 'tanjakan-pegunungan', 'keselamatan'],
            ],
            [
                'slug' => 'pengecekan-komponen-wajib-mobil-sebelum-perjalanan-jauh',
                'category_slug' => 'suv-premium',
                'type' => 'article',
                'title' => 'Pengecekan Komponen Wajib Mobil Sebelum Perjalanan Jauh Agar Aman dan Bebas Kendala',
                'excerpt' => 'Checklist praktis memeriksa kondisi ban, sistem rem, oli mesin dan cairan coolant, aki, wiper, hingga performa AC sebelum menempuh perjalanan luar kota jarak jauh.',
                'content' => '<p>Mayoritas kendala teknis di tengah perjalanan jauh sebenarnya dapat dicegah lewat inspeksi sederhana 2–3 hari sebelum keberangkatan. Berikut daftar komponen wajib yang perlu diperiksa secara menyeluruh.</p>'
                    . '<h3>1. Kondisi Ban, Alur Tapak, dan Tekanan Angin</h3>'
                    . '<p>Periksa ketebalan alur ban (pastikan masih di atas indikator <em>Tread Wear Indicator / TWI</em>), cek apakah ada benjolan atau retak di dinding ban, dan sesuaikan tekanan angin dalam kondisi ban dingin mengacu pada stiker spesifikasi di pilar pintu pengemudi—termasuk ban serep.</p>'
                    . '<h3>2. Sistem Pengereman (Kampas dan Minyak Rem)</h3>'
                    . '<p>Pastikan ketebalan kampas rem masih memadai, tidak terdengar bunyi decit logam saat mengerem, serta ketinggian minyak rem berada di antara batas MIN dan MAX. Minyak rem yang sudah terlalu keruh sebaiknya dikuras karena titik didihnya menurun dan berisiko memicu rem blong di turunan panjang.</p>'
                    . '<h3>3. Oli Mesin dan Cairan Radiator (Coolant)</h3>'
                    . '<p>Tarik <em>dipstick</em> oli saat mesin dingin untuk memastikan volume dan warna oli masih layak pakai. Periksa juga tangki cadangan <em>coolant</em> radiator agar tetap pada level normal serta pastikan tidak ada rembesan pada selang radiator guna mencegah <em>overheat</em>.</p>'
                    . '<h3>4. Kesehatan Aki, Wiper, dan Sistem AC</h3>'
                    . '<ul>'
                    . '<li><strong>Aki:</strong> cek tegangan ideal (sekitar 12,4–12,7 volt saat mesin mati) dan bersihkan terminal dari kerak oksidasi.</li>'
                    . '<li><strong>Wiper &amp; lampu:</strong> pastikan karet wiper menyapu air bersih tanpa meninggalkan garis, isi penuh cairan <em>washer</em>, serta uji semua lampu utama, rem, dan sein.</li>'
                    . '<li><strong>AC kabin:</strong> pastikan hembusan dingin stabil dan filter kabin bersih agar perjalanan jauh tetap nyaman tanpa kaca berembun saat hujan.</li>'
                    . '</ul>',
                'featured_image' => 'images/posts/engine-tech.jpg',
                'author_name' => 'Tim Edukasi Otomotif',
                'read_time' => 6,
                'views_count' => 398,
                'published_at' => Carbon::now()->subDays(1)->subHours(4),
                'tags' => ['persiapan-perjalanan-jauh', 'perawatan-kendaraan', 'keselamatan'],
            ],
            [
                'slug' => 'teknik-berkendara-hemat-bbm-eco-driving-harian-dan-tol',
                'category_slug' => 'city-car',
                'type' => 'article',
                'title' => 'Teknik Berkendara Hemat BBM (Eco-Driving) yang Efektif untuk Rute Harian dan Jalan Tol',
                'excerpt' => 'Pelajari kebiasaan eco-driving yang terbukti menekan konsumsi bahan bakar hingga 15–20%: akselerasi bertahap, menjaga momentum kendaraan, tekanan ban ideal, dan pengaturan AC efisien.',
                'content' => '<p>Efisiensi bahan bakar tidak hanya ditentukan oleh kapasitas mesin atau teknologi mobil, melainkan juga sangat dipengaruhi oleh pola mengemudi. Penerapan teknik <strong>eco-driving</strong> secara konsisten dapat menghemat konsumsi BBM sekitar 10–20% sekaligus memperpanjang usia komponen rem dan ban.</p>'
                    . '<h3>1. Lakukan Akselerasi Halus dan Bertahap</h3>'
                    . '<p>Menginjak pedal gas secara mendadak saat mulai berjalan memaksa sistem injeksi menyemprotkan bahan bakar berlebih. Tekan pedal gas secara progresif dan jaga putaran mesin di rentang efisien (umumnya 1.500–2.500 rpm untuk mobil bensin) saat berpindah gigi.</p>'
                    . '<h3>2. Jaga Momentum dan Antisipasi Lalu Lintas</h3>'
                    . '<p>Amati arus kendaraan 3–4 mobil di depan Anda. Ketika melihat lampu merah atau perlambatan lalu lintas, lepaskan pedal gas lebih awal agar mobil meluncur memanfaatkan momentum (<em>engine coasting</em>) alih-alih melaju kencang lalu mengerem mendadak.</p>'
                    . '<h3>3. Pertahankan Kecepatan Konstan dan Tekanan Ban Ideal</h3>'
                    . '<ul>'
                    . '<li>Di jalan tol, kecepatan stabil pada kisaran <strong>80–90 km/jam</strong> umumnya memberikan rasio hambatan udara dan efisiensi paling optimal.</li>'
                    . '<li>Tekanan ban yang kurang 15–20% meningkatkan hambatan gulir (<em>rolling resistance</em>) sehingga mesin bekerja lebih berat dan boros BBM.</li>'
                    . '<li>Kurangi barang bawaan tidak perlu di bagasi dan atur suhu AC secara wajar (23–25&deg;C) agar beban kompresor tetap efisien.</li>'
                    . '</ul>'
                    . '<p>Selain menekan pengeluaran bahan bakar bulanan, gaya berkendara <em>eco-driving</em> juga menciptakan perjalanan yang jauh lebih tenang, aman, dan nyaman bagi seluruh penumpang.</p>',
                'featured_image' => 'images/hero-car.jpg',
                'author_name' => 'Tim Edukasi Otomotif',
                'read_time' => 5,
                'views_count' => 352,
                'published_at' => Carbon::now()->subDays(2),
                'tags' => ['eco-driving', 'efisiensi-bbm', 'city-car', 'perawatan-kendaraan'],
            ],
        ];

        foreach ($postsData as $item) {
            $categoryId = $categories[$item['category_slug']]->id;
            $tagIds = collect($item['tags'])
                ->map(fn (string $tagSlug) => $tags[$tagSlug]->id)
                ->all();

            $post = Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'user_id' => $authorId,
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'featured_image' => $item['featured_image'],
                    'author_name' => $item['author_name'],
                    'read_time' => $item['read_time'],
                    'status' => 'published',
                    'show_on_home' => true,
                    'views_count' => $item['views_count'],
                    'published_at' => $item['published_at'],
                ]
            );

            $post->tags()->syncWithoutDetaching($tagIds);
        }

        // Bersihkan cache daftar publik agar konten baru langsung tampil
        PublicCache::flush();
    }
}
