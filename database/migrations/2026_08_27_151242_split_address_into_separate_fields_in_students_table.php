<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('house_street', 255)->nullable()->after('address');
            $table->string('barangay', 150)->nullable()->after('house_street');
            $table->string('city_municipality', 150)->nullable()->after('barangay');
            $table->string('province', 150)->nullable()->after('city_municipality');
            $table->string('postal_code', 20)->nullable()->after('province');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['house_street', 'barangay', 'city_municipality', 'province', 'postal_code']);
        });
    }
};
