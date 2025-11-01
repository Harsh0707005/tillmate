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
        Schema::table('general_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('general_settings', 'default_tax_rate')) {
                $table->decimal('default_tax_rate', 8, 2)->default(0)->nullable();
            }
            if (!Schema::hasColumn('general_settings', 'default_discount_type')) {
                $table->string('default_discount_type')->default('Flat')->nullable();
            }
            if (!Schema::hasColumn('general_settings', 'default_discount_value')) {
                $table->decimal('default_discount_value', 8, 2)->default(0)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            if (Schema::hasColumn('general_settings', 'default_tax_rate')) {
                $table->dropColumn('default_tax_rate');
            }
            if (Schema::hasColumn('general_settings', 'default_discount_type')) {
                $table->dropColumn('default_discount_type');
            }
            if (Schema::hasColumn('general_settings', 'default_discount_value')) {
                $table->dropColumn('default_discount_value');
            }
        });
    }
};
