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
            // Add missing product detail fields
            $table->integer('units_per_pack')->nullable()->after('distributor_id');
            $table->decimal('unit_size_value', 10, 2)->nullable()->after('units_per_pack');
            $table->string('unit_size_unit', 20)->nullable()->after('unit_size_value'); // e.g., 'ml', 'g', 'kg', 'oz', 'lb'
            $table->decimal('total_pack_weight_gml', 10, 2)->nullable()->after('unit_size_unit');
            $table->string('source_currency', 10)->default('USD')->after('price'); // e.g., 'USD', 'JMD', 'EUR'
            $table->string('image_url_alt1')->nullable()->after('image');
            
            // Add alias columns that reference existing columns (for compatibility)
            // These will be virtual columns or we can use accessors in the model
            // For now, we'll add them as nullable columns that can be synced with main fields
            
            $table->index('units_per_pack');
            $table->index('source_currency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_products', function (Blueprint $table) {
            $table->dropIndex(['units_per_pack']);
            $table->dropIndex(['source_currency']);
            $table->dropColumn([
                'units_per_pack',
                'unit_size_value',
                'unit_size_unit',
                'total_pack_weight_gml',
                'source_currency',
                'image_url_alt1',
            ]);
        });
    }
};
