<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUserIdToSuppliersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('suppliers', 'user_id')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->unsignedInteger('user_id')->nullable()->after('id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('suppliers', 'user_id')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
}
