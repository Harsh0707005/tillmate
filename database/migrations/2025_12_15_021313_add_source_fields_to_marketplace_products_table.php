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
            $table->string('source_product_id')->nullable()->after('source_currency');
            $table->string('source_product_url')->nullable()->after('source_product_id');
            
            $table->index('source_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_products', function (Blueprint $table) {
            $table->dropIndex(['source_product_id']);
            $table->dropColumn(['source_product_id', 'source_product_url']);
        });
    }
};
