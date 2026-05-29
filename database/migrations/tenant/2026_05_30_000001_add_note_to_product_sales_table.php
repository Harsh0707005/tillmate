<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNoteToProductSalesTable extends Migration
{
    public function up(): void
    {
        Schema::table('product_sales', function (Blueprint $table) {
            if (!Schema::hasColumn('product_sales', 'note')) {
                $table->text('note')->nullable()->after('total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_sales', function (Blueprint $table) {
            if (Schema::hasColumn('product_sales', 'note')) {
                $table->dropColumn('note');
            }
        });
    }
}
