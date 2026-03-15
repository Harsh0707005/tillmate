<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddIsRecurringToSalesTable extends Migration
{
    /**
     * Run the migrations.
     * This migration is tenant-specific and will run for all tenants (existing and new).
     *
     * @return void
     */
    public function up()
    {
        // Check if column already exists to prevent errors
        if (!Schema::hasColumn('sales', 'is_recurring')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->tinyInteger('is_recurring')->default(0)->after('sale_status')->comment('0 = one-time payment, 1 = recurring payment/subscription');
            });
            
            // After adding the column, update all existing sales to have is_recurring = 0 (one-time payment) by default
            // This ensures existing tenants' data is properly initialized
            // Note: Since we just added the column with default(0), existing records should already have 0,
            // but we update explicitly to be safe
            DB::table('sales')->update(['is_recurring' => 0]);
        } else {
            // If column already exists, just ensure all null values are set to 0
            DB::table('sales')->whereNull('is_recurring')->update(['is_recurring' => 0]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('sales', 'is_recurring')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->dropColumn('is_recurring');
            });
        }
    }
}

