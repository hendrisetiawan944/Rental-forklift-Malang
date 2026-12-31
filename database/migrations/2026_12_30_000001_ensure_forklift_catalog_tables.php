<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        // Keep production catalog data intact during rollback.
    }
};
