<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            $table->longText('featured_image')->nullable()->change();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->longText('featured_image')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->change();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->change();
        });
    }
};
