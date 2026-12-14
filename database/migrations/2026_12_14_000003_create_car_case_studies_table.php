<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('brand');
            $table->string('segment');
            $table->string('transmission');
            $table->string('capacity');
            $table->string('engine');
            $table->string('fuel_type');
            $table->string('drivetrain');
            $table->decimal('rating', 3, 1)->default(4.5);
            $table->unsignedSmallInteger('read_time')->default(7);
            $table->text('summary');
            $table->string('founder');
            $table->string('founded_year', 20);
            $table->longText('history_founding');
            $table->longText('history_evolution');
            $table->longText('tech_transmission');
            $table->longText('tech_engine');
            $table->longText('tech_fuel');
            $table->longText('tech_chassis');
            $table->json('pros')->nullable();
            $table->json('cons')->nullable();
            $table->longText('conclusion');
            $table->string('featured_image')->nullable();
            $table->string('author_name')->default('Tim Redaksi Otomotif');
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['published', 'draft'])->default('published');
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'segment']);
            $table->index('views_count');
        });

        Schema::create('car_case_study_tag', function (Blueprint $table) {
            $table->foreignId('car_case_study_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['car_case_study_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_case_study_tag');
        Schema::dropIfExists('car_case_studies');
    }
};
