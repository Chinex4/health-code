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
        Schema::table('users', function (Blueprint $table) {
            $table->string('shipping_first_name', 100)->nullable()->after('profile_photo_path');
            $table->string('shipping_last_name', 100)->nullable()->after('shipping_first_name');
            $table->string('shipping_phone', 50)->nullable()->after('shipping_last_name');
            $table->string('shipping_company')->nullable()->after('shipping_phone');
            $table->string('shipping_country', 100)->nullable()->after('shipping_company');
            $table->string('shipping_street_address')->nullable()->after('shipping_country');
            $table->string('shipping_city', 100)->nullable()->after('shipping_street_address');
            $table->string('shipping_state', 100)->nullable()->after('shipping_city');
            $table->string('shipping_zip_code', 30)->nullable()->after('shipping_state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_first_name',
                'shipping_last_name',
                'shipping_phone',
                'shipping_company',
                'shipping_country',
                'shipping_street_address',
                'shipping_city',
                'shipping_state',
                'shipping_zip_code',
            ]);
        });
    }
};
