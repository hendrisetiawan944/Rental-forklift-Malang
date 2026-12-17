<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            if (! Schema::hasColumn('car_case_studies', 'price_self_drive')) {
                $table->unsignedInteger('price_self_drive')->nullable()->after('rating');
            }
            if (! Schema::hasColumn('car_case_studies', 'price_driver_bbm')) {
                $table->unsignedInteger('price_driver_bbm')->nullable()->after('price_self_drive');
            }
            if (! Schema::hasColumn('car_case_studies', 'price_weekly_day')) {
                $table->unsignedInteger('price_weekly_day')->nullable()->after('price_driver_bbm');
            }
        });
    }

    public function down(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            $columns = array_filter(
                ['price_self_drive', 'price_driver_bbm', 'price_weekly_day'],
                fn (string $col) => Schema::hasColumn('car_case_studies', $col)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
