<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('type', 30)->default('all');
                $table->text('description')->nullable();
                $table->string('color', 30)->default('blue');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tags')) {
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('type', 30)->default('article')->index();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('content')->nullable();
                $table->longText('featured_image')->nullable();
                $table->string('author_name', 120)->default('Admin Forklift Malang');
                $table->unsignedSmallInteger('read_time')->default(5);
                $table->string('status', 30)->default('published')->index();
                $table->boolean('show_on_home')->default(true);
                $table->unsignedBigInteger('views_count')->default(0);
                $table->timestamp('published_at')->nullable()->index();
                $table->timestamps();
            });
        } else {
            Schema::table('posts', function (Blueprint $table) {
                if (! Schema::hasColumn('posts', 'category_id')) {
                    $table->unsignedBigInteger('category_id')->nullable()->index();
                }
                if (! Schema::hasColumn('posts', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                }
                if (! Schema::hasColumn('posts', 'type')) {
                    $table->string('type', 30)->default('article')->index();
                }
                if (! Schema::hasColumn('posts', 'excerpt')) {
                    $table->text('excerpt')->nullable();
                }
                if (! Schema::hasColumn('posts', 'content')) {
                    $table->longText('content')->nullable();
                }
                if (! Schema::hasColumn('posts', 'featured_image')) {
                    $table->longText('featured_image')->nullable();
                }
                if (! Schema::hasColumn('posts', 'author_name')) {
                    $table->string('author_name', 120)->default('Admin Forklift Malang');
                }
                if (! Schema::hasColumn('posts', 'read_time')) {
                    $table->unsignedSmallInteger('read_time')->default(5);
                }
                if (! Schema::hasColumn('posts', 'status')) {
                    $table->string('status', 30)->default('published')->index();
                }
                if (! Schema::hasColumn('posts', 'show_on_home')) {
                    $table->boolean('show_on_home')->default(true);
                }
                if (! Schema::hasColumn('posts', 'views_count')) {
                    $table->unsignedBigInteger('views_count')->default(0);
                }
                if (! Schema::hasColumn('posts', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->index();
                }
            });

            // Pastikan featured_image dapat menampung URL maupun fallback data URI jika diperlukan
            $driver = DB::connection()->getDriverName();
            if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('posts', 'featured_image')) {
                try {
                    DB::statement('ALTER TABLE `posts` MODIFY `featured_image` LONGTEXT NULL');
                } catch (\Throwable) {
                    // Abaikan bila tidak diizinkan atau sudah LONGTEXT
                }
            }
        }

        if (! Schema::hasTable('post_tag')) {
            Schema::create('post_tag', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id')->index();
                $table->unsignedBigInteger('tag_id')->index();
                $table->unique(['post_id', 'tag_id']);
            });
        }

        if (! Schema::hasTable('forklift_case_studies')) {
            Schema::create('forklift_case_studies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('brand', 100)->nullable();
                $table->string('segment', 80)->default('Diesel')->index();
                $table->string('transmission', 120)->nullable();
                $table->string('capacity', 60)->nullable();
                $table->string('engine', 150)->nullable();
                $table->string('fuel_type', 100)->nullable();
                $table->string('drivetrain', 100)->nullable();
                $table->decimal('rating', 3, 1)->default(4.9);
                $table->unsignedInteger('price_self_drive')->nullable();
                $table->unsignedInteger('price_driver_bbm')->nullable();
                $table->unsignedInteger('price_weekly_day')->nullable();
                $table->unsignedSmallInteger('read_time')->default(5);
                $table->text('summary')->nullable();
                $table->string('founder', 120)->nullable();
                $table->string('founded_year', 20)->nullable();
                $table->longText('history_founding')->nullable();
                $table->longText('history_evolution')->nullable();
                $table->longText('tech_transmission')->nullable();
                $table->longText('tech_engine')->nullable();
                $table->longText('tech_fuel')->nullable();
                $table->longText('tech_chassis')->nullable();
                $table->json('pros')->nullable();
                $table->json('cons')->nullable();
                $table->longText('conclusion')->nullable();
                $table->longText('featured_image')->nullable();
                $table->string('author_name', 120)->default('Admin Forklift Malang');
                $table->boolean('is_featured')->default(false);
                $table->string('status', 30)->default('published')->index();
                $table->unsignedBigInteger('views_count')->default(0);
                $table->timestamp('published_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('forklift_case_study_tag')) {
            Schema::create('forklift_case_study_tag', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('forklift_case_study_id')->index();
                $table->unsignedBigInteger('tag_id')->index();
                $table->unique(['forklift_case_study_id', 'tag_id'], 'fcs_tag_unique');
            });
        }

        if (! Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('whatsapp', 50);
                $table->string('subject')->nullable();
                $table->text('message');
                $table->boolean('is_read')->default(false)->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('page_views')) {
            Schema::create('page_views', function (Blueprint $table) {
                $table->id();
                $table->string('viewable_type')->nullable();
                $table->unsignedBigInteger('viewable_id')->nullable();
                $table->string('path');
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->unsignedInteger('read_seconds')->default(240);
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamp('viewed_at')->index();
                $table->timestamps();

                $table->index(['viewable_type', 'viewable_id']);
            });
        }
    }

    public function down(): void
    {
        // Migration sinkronisasi idempoten: tidak menghapus tabel produksi untuk mencegah kehilangan data.
    }
};
