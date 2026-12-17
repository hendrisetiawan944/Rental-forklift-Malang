<?php

namespace Tests\Feature;

use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RentalMobilMalangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_home_page_displays_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('RENTAL MOBIL MALANG')
            ->assertSee('PLATFORM SEWA MOBIL & EDUKASI OTOMOTIF TERBAIK DI MALANG')
            ->assertSee('Sewa Mobil Malang Terbaik & Edukasi Otomotif Terpercaya')
            ->assertSee('Jelajahi Unit Mobil')
            ->assertSee('hero-zenix-duo.jpg')
            ->assertSee('Toyota Innova Zenix (Hybrid)')
            ->assertSee('Performa & Efisiensi Tinggi')
            ->assertSee('Cari mobil (Avanza, XL7, Calya)...')
            ->assertSee('Paket: Lepas Kunci / 24 Jam')
            ->assertSee('Semua Armada')
            ->assertSee('Semua Transmisi')
            ->assertSee('Cari Armada')
            ->assertSee('Toyota Innova Zenix')
            ->assertSee('Honda Brio')
            ->assertSee('Mitsubishi Pajero Sport')
            ->assertSee('Pilihan Unit Mobil Populer')
            ->assertSee('Detail Unit')
            ->assertSee('Standar Baru Sewa Mobil Berbasis Data')
            ->assertSee('Cara Pesan dalam')
            ->assertSee('3 Langkah Simpel')
            ->assertSee('INTERACTIVE TRIP PLANNER')
            ->assertSee('Kota Batu & Wisata Selecta')
            ->assertSee('FAQ Seputar')
            ->assertSee('Sewa Mobil Malang')
            ->assertSee('Berita Otomotif')
            ->assertSee('Panduan Perjalanan')
            ->assertSee('Hubungi Kami');
    }

    public function test_case_study_detail_page_tracks_views_and_renders_sections(): void
    {
        $cs = CarCaseStudy::where('slug', 'toyota-innova-zenix')->firstOrFail();
        $initialViews = $cs->views_count;
        $initialLogCount = PageView::count();

        $response = $this->get('/unit-mobil/toyota-innova-zenix');

        $response->assertOk()
            ->assertSee('Profil & Spesifikasi Unit: Toyota Innova Zenix')
            ->assertSee('Sewa & Booking')
            ->assertSee('Booking via WhatsApp')
            ->assertSee('0838-6612-3474')
            ->assertSee('Pendirian')
            ->assertSee('Evolusi Model')
            ->assertSee('Sistem Transmisi')
            ->assertSee('Evaluasi & Catatan Performa Unit')
            ->assertSee('Ringkasan Evaluasi Unit')
            ->assertDontSee('Studi Kasus')
            ->assertDontSee('Tersedia Hari Ini');

        // URL lama /studi-kasus/{slug} redirect permanen 301 ke /unit-mobil/{slug}
        $this->get('/studi-kasus/toyota-innova-zenix')->assertStatus(301)->assertRedirect('/unit-mobil/toyota-innova-zenix');

        $this->assertEquals($initialViews + 1, $cs->fresh()->views_count);
        $this->assertEquals($initialLogCount + 1, PageView::count());
    }

    public function test_public_listing_and_detail_pages_work(): void
    {
        $this->get('/unit-mobil')->assertOk()->assertSee('Toyota Innova Zenix')->assertDontSee('Studi Kasus');
        $this->get('/studi-kasus?q=avanza')->assertStatus(301)->assertRedirect('/unit-mobil?q=avanza');
        $this->get('/berita')->assertOk()->assertSee('Berita Otomotif Terbaru');
        $this->get('/artikel')->assertOk()->assertSee('Artikel');
        $this->get('/masuk')->assertOk();
        $this->get('/daftar')->assertOk();

        $news = Post::news()->published()->firstOrFail();
        $article = Post::articles()->published()->firstOrFail();

        $this->get('/berita/' . $news->slug)->assertOk()->assertSee($news->title);
        $this->get('/artikel/' . $article->slug)->assertOk()->assertSee($article->title);
    }

    public function test_contact_form_saves_message_to_database(): void
    {
        $response = $this->post('/hubungi-kami', [
            'full_name' => 'Andi Wijaya',
            'whatsapp' => '081234560000',
            'message' => 'Halo, saya ingin bertanya tentang performa Innova Zenix di jalur Batu.',
        ]);

        $response->assertRedirect(route('home') . '#hubungi-kami');
        $this->assertDatabaseHas('contact_messages', [
            'full_name' => 'Andi Wijaya',
            'whatsapp' => '081234560000',
        ]);
    }

    public function test_admin_pages_require_admin_authentication(): void
    {
        $this->get('/backoffice/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/backoffice/studi-kasus')->assertRedirect(route('admin.login'));
        $this->get('/backoffice/konten')->assertRedirect(route('admin.login'));

        $member = User::where('role', 'member')->firstOrFail();
        $this->actingAs($member)->get('/backoffice/dashboard')->assertRedirect(route('home'));
    }

    public function test_admin_author_options_use_the_admin_and_preserve_existing_authors(): void
    {
        $this->actingAs(User::where('role', 'admin')->firstOrFail());

        $this->get('/backoffice/konten/create')
            ->assertOk()
            ->assertSee('<option value="Admin Rental Mobil Malang"', false)
            ->assertDontSee('<option value="Tim Redaksi Rental Mobil Malang"', false)
            ->assertDontSee('<option value="Redaksi Berita Otomotif"', false)
            ->assertDontSee('<option value="Tim Teknis Otomotif"', false)
            ->assertDontSee('<option value="Edukasi Rental Mobil Malang"', false);

        $this->get('/backoffice/studi-kasus/create')
            ->assertOk()
            ->assertSee('<option value="Admin Rental Mobil Malang"', false)
            ->assertDontSee('<option value="Tim Redaksi Rental Mobil Malang"', false)
            ->assertDontSee('<option value="Redaksi Berita Otomotif"', false)
            ->assertDontSee('<option value="Tim Teknis Otomotif"', false)
            ->assertDontSee('<option value="Edukasi Rental Mobil Malang"', false);

        $legacyPost = Post::where('author_name', '!=', 'Admin Rental Mobil Malang')->firstOrFail();
        $this->get('/backoffice/konten/' . $legacyPost->id . '/edit')
            ->assertOk()
            ->assertSee('<option value="' . e($legacyPost->author_name) . '" selected>', false);

        $legacyCaseStudy = CarCaseStudy::where('author_name', '!=', 'Admin Rental Mobil Malang')->firstOrFail();
        $this->get('/backoffice/studi-kasus/' . $legacyCaseStudy->id . '/edit')
            ->assertOk()
            ->assertSee('<option value="' . e($legacyCaseStudy->author_name) . '" selected>', false);
    }

    public function test_admin_login_and_dashboard_analytics_work(): void
    {
        $this->get('/backoffice/login')->assertOk()->assertSee('Masuk ke Panel Admin');

        $loginRes = $this->post('/backoffice/login', [
            'email' => 'admin@rentalmobilmalang.id',
            'password' => 'password123',
        ]);

        $loginRes->assertRedirect(route('admin.dashboard'));

        $this->get('/backoffice/dashboard')
            ->assertOk()
            ->assertSee('Total Studi Kasus')
            ->assertSee('Tren Pembaca')
            ->assertSee('Top Studi Kasus Terpopuler')
            ->assertSee('Aktivitas Konten Terbaru');

        foreach (['today', '7d', '30d', '6m', '1y'] as $range) {
            $this->getJson('/backoffice/dashboard/chart-data?range=' . $range)
                ->assertOk()
                ->assertJsonStructure(['range', 'labels', 'values', 'peak_value', 'peak_label', 'avg_read_time']);
        }
    }

    public function test_admin_crud_case_studies_posts_taxonomy_and_account(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();
        $tag = Tag::firstOrFail();

        $this->actingAs($admin);

        // 1. CRUD Studi Kasus
        $this->get('/backoffice/studi-kasus')->assertOk();
        $this->get('/backoffice/studi-kasus/create')->assertOk();

        $this->post('/backoffice/studi-kasus', [
            'name' => 'Toyota Avanza Veloz',
            'brand' => 'Toyota',
            'segment' => 'MPV / Keluarga',
            'category_id' => $category->id,
            'transmission' => 'CVT',
            'capacity' => '7 Penumpang',
            'engine' => '1.5L Dual VVT-i',
            'fuel_type' => 'Bensin',
            'drivetrain' => 'FWD',
            'rating' => 4.6,
            'read_time' => 7,
            'author_name' => 'Tim Redaksi',
            'summary' => 'MPV keluarga populer dengan desain modern dan fitur keselamatan lengkap.',
            'founder' => 'Kiichiro Toyoda',
            'founded_year' => '1937',
            'history_founding' => 'Sejarah singkat pabrikan Toyota.',
            'history_evolution' => 'Evolusi Avanza menjadi penggerak roda depan.',
            'tech_transmission' => 'Transmisi D-CVT halus.',
            'tech_engine' => 'Mesin 1.5L 2NR-VE bertenaga.',
            'tech_fuel' => 'Irit hingga 16 km/liter.',
            'tech_chassis' => 'Platform DNGA nyaman.',
            'pros' => ['Kabin lega', 'Fitur TSS lengkap'],
            'cons' => ['Tenaga menengah di tanjakan penuh'],
            'conclusion' => 'Pilihan serbaguna untuk keluarga.',
            'status' => 'published',
            'tags' => [$tag->id],
        ])->assertRedirect(route('admin.case-studies.index'));

        $createdCs = CarCaseStudy::where('name', 'Toyota Avanza Veloz')->firstOrFail();
        $this->get('/backoffice/studi-kasus/' . $createdCs->id . '/edit')->assertOk();
        $this->delete('/backoffice/studi-kasus/' . $createdCs->id)->assertRedirect(route('admin.case-studies.index'));

        // 2. CRUD Berita & Artikel
        $this->get('/backoffice/konten')->assertOk();
        $this->get('/backoffice/konten/create')->assertOk();

        $this->post('/backoffice/konten', [
            'type' => 'article',
            'title' => 'Tips Berkendara Aman di Jalur Pujon Malang',
            'category_id' => $category->id,
            'excerpt' => 'Panduan penting menjaga rem dan transmisi di jalur perbukitan.',
            'content' => '<p>Selalu gunakan gigi rendah saat turunan panjang.</p>',
            'author_name' => 'Tim Redaksi',
            'read_time' => 5,
            'status' => 'published',
            'show_on_home' => 1,
            'tags' => [$tag->id],
        ])->assertRedirect(route('admin.posts.index'));

        $createdPost = Post::where('title', 'Tips Berkendara Aman di Jalur Pujon Malang')->firstOrFail();
        $this->get('/backoffice/konten/' . $createdPost->id . '/edit')->assertOk();
        $this->delete('/backoffice/konten/' . $createdPost->id)->assertRedirect(route('admin.posts.index'));

        // 3. Kategori & Tag
        $this->get('/backoffice/kategori-tag')->assertOk();
        $this->post('/backoffice/kategori', ['name' => 'Crossover', 'type' => 'case_study'])->assertRedirect(route('admin.taxonomy.index'));
        $this->post('/backoffice/tag', ['name' => 'Touring Malang'])->assertRedirect(route('admin.taxonomy.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Crossover']);
        $this->assertDatabaseHas('tags', ['name' => 'Touring Malang']);

        // 4. Pesan Masuk & Pengaturan Akun
        $this->get('/backoffice/pesan')->assertOk();
        $this->get('/backoffice/pengaturan-akun')->assertOk();

        $this->put('/backoffice/pengaturan-akun/profil', [
            'name' => 'Admin Rental Mobil Malang',
            'email' => 'admin@rentalmobilmalang.id',
            'job_title' => 'Chief Editor & Admin',
            'items_per_page' => 15,
        ])->assertRedirect(route('admin.settings.account'));

        $this->put('/backoffice/pengaturan-akun/password', [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('admin.settings.account'));

        $this->assertTrue(Hash::check('newpassword123', $admin->fresh()->password));
    }

    public function test_https_form_action_when_behind_https_proxy(): void
    {
        $response = $this->withServerVariables([
            'HTTP_HOST' => 'rentalmobilmalang.vercel.app',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'rentalmobilmalang.vercel.app',
            'HTTP_X_FORWARDED_PORT' => '443',
            'REMOTE_ADDR' => '10.0.0.1',
        ])->get('/backoffice/login');

        $response->assertOk()
            ->assertSee('action="https://rentalmobilmalang.vercel.app/backoffice/login"', false);
    }

    public function test_image_upload_uses_data_uri_on_vercel_read_only_filesystem(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();

        putenv('VERCEL=1');

        try {
            $this->actingAs($admin);

            $sampleImage = UploadedFile::fake()->createWithContent(
                'mobil.jpg',
                file_get_contents(public_path('images/cars/honda-brio.jpg'))
            );

            $this->post('/backoffice/studi-kasus', [
                'name' => 'Suzuki Ertiga Hybrid',
                'brand' => 'Suzuki',
                'segment' => 'MPV / Keluarga',
                'category_id' => $category->id,
                'transmission' => '4-Speed AT',
                'capacity' => '7 Penumpang',
                'engine' => '1.5L Smart Hybrid',
                'fuel_type' => 'Hybrid / Bensin',
                'drivetrain' => 'FWD',
                'rating' => 4.5,
                'read_time' => 6,
                'author_name' => 'Tim Redaksi',
                'summary' => 'MPV keluarga mild hybrid yang ekonomis.',
                'founder' => 'Michio Suzuki',
                'founded_year' => '1909',
                'history_founding' => 'Sejarah Suzuki.',
                'history_evolution' => 'Evolusi Ertiga.',
                'tech_transmission' => 'AT konvensional halus.',
                'tech_engine' => 'Mesin K15B + ISG.',
                'tech_fuel' => 'Irit hingga 17 km/liter.',
                'tech_chassis' => 'Platform HEARTECT.',
                'pros' => ['Irit BBM'],
                'cons' => ['Transmisi 4-percepatan'],
                'conclusion' => 'Cocok untuk keluarga harian.',
                'status' => 'published',
                'featured_image' => $sampleImage,
            ])->assertRedirect(route('admin.case-studies.index'));

            $cs = CarCaseStudy::where('name', 'Suzuki Ertiga Hybrid')->firstOrFail();
            $this->assertStringStartsWith('data:image/', $cs->featured_image);
            $this->assertStringStartsWith('/media/case-study/' . $cs->id, $cs->image_url);

            $mediaRes = $this->get($cs->image_url);
            $mediaRes->assertOk();
            $this->assertStringStartsWith('image/', (string) $mediaRes->headers->get('Content-Type'));

            // Beranda tidak boleh menyisipkan Base64 raksasa ke respons HTML (anti FUNCTION_RESPONSE_PAYLOAD_TOO_LARGE)
            $this->get('/')->assertOk()->assertDontSee('data:image/', false);

            // Hapus kembali — tidak boleh error filesystem
            $this->delete('/backoffice/studi-kasus/' . $cs->id)->assertRedirect(route('admin.case-studies.index'));

            // Uji juga upload pada PostController
            $samplePostImage = UploadedFile::fake()->createWithContent(
                'berita.jpg',
                file_get_contents(public_path('images/posts/malang-road.jpg'))
            );

            $this->post('/backoffice/konten', [
                'type' => 'news',
                'title' => 'Uji Upload Gambar Vercel',
                'category_id' => $category->id,
                'excerpt' => 'Ringkasan uji upload gambar tanpa tulis ke public.',
                'content' => '<p>Isi berita uji upload.</p>',
                'author_name' => 'Tim Redaksi',
                'read_time' => 4,
                'status' => 'published',
                'featured_image' => $samplePostImage,
            ])->assertRedirect(route('admin.posts.index'));

            $post = Post::where('title', 'Uji Upload Gambar Vercel')->firstOrFail();
            $this->assertStringStartsWith('data:image/', $post->featured_image);
            $this->assertStringStartsWith('/media/post/' . $post->id, $post->image_url);

            $postMediaRes = $this->get($post->image_url);
            $postMediaRes->assertOk();
            $this->assertStringStartsWith('image/', (string) $postMediaRes->headers->get('Content-Type'));

            $this->delete('/backoffice/konten/' . $post->id)->assertRedirect(route('admin.posts.index'));
        } finally {
            putenv('VERCEL');
        }
    }

    public function test_public_listing_cache_invalidates_when_admin_creates_post(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();

        // Hangatkan cache daftar berita publik
        $this->get('/berita')->assertOk()->assertDontSee('Berita Baru Cache Test');

        // Admin menambah berita baru -> harus otomatis flush cache publik
        $this->actingAs($admin)->post('/backoffice/konten', [
            'type' => 'news',
            'title' => 'Berita Baru Cache Test',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan berita uji invalidasi cache.',
            'content' => '<p>Konten berita uji cache.</p>',
            'author_name' => 'Tim Redaksi',
            'read_time' => 4,
            'status' => 'published',
        ])->assertRedirect(route('admin.posts.index'));

        // Daftar berita publik langsung menampilkan berita baru
        $this->get('/berita')->assertOk()->assertSee('Berita Baru Cache Test');
    }

    public function test_news_and_article_seeder_is_idempotent_and_populates_six_posts(): void
    {
        $slugs = [
            'toyota-kijang-innova-zenix-hybrid-mpv-keluarga-indonesia',
            'honda-brio-tetap-jadi-andalan-segmen-city-car-kompak',
            'suv-7-seater-ladder-frame-pilihan-tangguh-jalur-pegunungan',
            'panduan-memilih-mobil-keluarga-7-seater-kota-dan-pegunungan',
            'pengecekan-komponen-wajib-mobil-sebelum-perjalanan-jauh',
            'teknik-berkendara-hemat-bbm-eco-driving-harian-dan-tol',
        ];

        $initialPostCount = Post::count();
        $initialCategoryCount = Category::count();
        $initialTagCount = Tag::count();

        // Jalankan seeder lagi — tidak boleh menambah duplikasi
        $this->seed(\Database\Seeders\NewsAndArticleSeeder::class);

        $this->assertSame($initialPostCount, Post::count());
        $this->assertSame($initialCategoryCount, Category::count());
        $this->assertSame($initialTagCount, Tag::count());

        $seededPosts = Post::with('tags', 'category')->whereIn('slug', $slugs)->get();
        $this->assertCount(6, $seededPosts);
        $this->assertSame(3, $seededPosts->where('type', 'news')->count());
        $this->assertSame(3, $seededPosts->where('type', 'article')->count());

        foreach ($seededPosts as $post) {
            $this->assertSame('published', $post->status);
            $this->assertTrue($post->show_on_home);
            $this->assertNotNull($post->published_at);
            $this->assertNotNull($post->category);
            $this->assertGreaterThan(0, $post->tags->count());
            $this->assertStringStartsWith('images/', (string) $post->featured_image);
        }

        // Pastikan 4 kategori utama tersedia
        foreach (['city-car', 'mobil-keluarga-mpv', 'suv-premium', 'mobil-mewah-luxury'] as $catSlug) {
            $this->assertDatabaseHas('categories', ['slug' => $catSlug]);
        }
    }

    public function test_post_slug_is_always_unique_and_stray_html_markup_is_sanitized(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();

        $dirtyContent = '<!--bindings={"ng-reflect-ng-if":"true"}-->'
            . '<p data-path-to-node="0" class="ng-star-inserted">'
            . '<ng-star-inserted><span data-path-to-node="0,0" class="ng-star-inserted"><strong>Toyota Innova Zenix</strong> sangat nyaman di Malang.</span></ng-star-inserted>'
            . '<!----></p>'
            . '<h3 _ngcontent-abc-c12="">Keunggulan Utama</h3>'
            . '<ul><li>Efisiensi BBM tinggi</li></ul>';

        $payload = [
            'type' => 'news',
            'title' => 'Uji Judul Duplikat Otomotif',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan uji slug unik dan pembersihan HTML.',
            'content' => $dirtyContent,
            'author_name' => 'Tim Redaksi',
            'read_time' => 4,
            'status' => 'published',
        ];

        $this->actingAs($admin)->post('/backoffice/konten', $payload)->assertRedirect(route('admin.posts.index'));
        $this->actingAs($admin)->post('/backoffice/konten', $payload)->assertRedirect(route('admin.posts.index'));

        $posts = Post::where('title', 'Uji Judul Duplikat Otomotif')->orderBy('id')->get();
        $this->assertCount(2, $posts);
        $this->assertSame('uji-judul-duplikat-otomotif', $posts[0]->slug);
        $this->assertSame('uji-judul-duplikat-otomotif-2', $posts[1]->slug);

        // Pastikan komentar HTML dan markup Angular/data-path-to-node dibersihkan
        $sanitized = $posts[0]->content;
        $this->assertStringNotContainsString('<!--', $sanitized);
        $this->assertStringNotContainsString('ng-star-inserted', $sanitized);
        $this->assertStringNotContainsString('data-path-to-node', $sanitized);
        $this->assertStringNotContainsString('_ngcontent', $sanitized);
        $this->assertStringContainsString('<p><strong>Toyota Innova Zenix</strong> sangat nyaman di Malang.</p>', $sanitized);
        $this->assertStringContainsString('<h3>Keunggulan Utama</h3>', $sanitized);
        $this->assertStringContainsString('<ul><li>Efisiensi BBM tinggi</li></ul>', $sanitized);

        // Update post ke-2 dengan slug yang sama dengan post pertama -> tetap harus unik
        $this->actingAs($admin)->put('/backoffice/konten/' . $posts[1]->id, array_merge($payload, [
            'slug' => 'uji-judul-duplikat-otomotif',
        ]))->assertRedirect(route('admin.posts.index'));

        $posts[1]->refresh();
        $this->assertNotSame($posts[0]->slug, $posts[1]->slug);
        $this->assertNotEmpty($posts[1]->slug);
    }

    public function test_admin_can_save_custom_rental_prices_for_case_study(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post('/backoffice/studi-kasus', [
            'name' => 'Toyota Avanza Custom Harga',
            'brand' => 'Toyota',
            'segment' => 'MPV / Keluarga',
            'transmission' => 'CVT',
            'capacity' => '7 Penumpang',
            'engine' => '1.5L 2NR-VE',
            'fuel_type' => 'Bensin',
            'drivetrain' => 'FWD',
            'rating' => 4.9,
            'price_self_drive' => 425000,
            'price_driver_bbm' => 725000,
            'price_weekly_day' => 360000,
            'read_time' => 6,
            'summary' => 'Ringkasan uji simpan tarif sewa custom dari panel admin.',
            'founder' => 'Kiichiro Toyoda',
            'founded_year' => '1937',
            'history_founding' => 'Sejarah pendirian Toyota.',
            'history_evolution' => 'Evolusi Avanza generasi terbaru.',
            'tech_transmission' => 'Dual Mode CVT halus.',
            'tech_engine' => 'Mesin 1.5L DOHC Dual VVT-i.',
            'tech_fuel' => '15,8 km/L kombinasi.',
            'tech_chassis' => 'Suspensi nyaman untuk jalanan Malang.',
            'pros' => ['Kabin lega'],
            'cons' => ['Ground clearance standar'],
            'conclusion' => 'Cocok untuk keluarga di Malang Raya.',
            'author_name' => 'Admin Rental Mobil Malang',
            'status' => 'published',
            'is_featured' => 1,
        ])->assertRedirect(route('admin.case-studies.index'));

        $cs = CarCaseStudy::where('name', 'Toyota Avanza Custom Harga')->firstOrFail();
        $this->assertSame(425000, $cs->price_self_drive);
        $this->assertSame(725000, $cs->price_driver_bbm);
        $this->assertSame(360000, $cs->price_weekly_day);

        $profile = $cs->rental_profile;
        $this->assertSame(425000, $profile['price_self_drive']);
        $this->assertSame(725000, $profile['price_driver_bbm']);
        $this->assertSame(360000, $profile['price_weekly_day']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Toyota Avanza Custom Harga')
            ->assertSee('Rp 425.000');
    }
}
