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
        Schema::table('marketplace_products', function (Blueprint $table) {
            $table->foreignId('distributor_id')->nullable()->after('brand_id')->constrained('marketplace_distributors')->onDelete('set null');
            $table->index('distributor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_products', function (Blueprint $table) {
            $table->dropForeign(['distributor_id']);
            $table->dropIndex(['distributor_id']);
            $table->dropColumn('distributor_id');
        });
    }
};
