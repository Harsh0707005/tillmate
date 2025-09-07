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
            $table->string('powertranz_id')->nullable();
            $table->string('powertranz_password')->nullable();
            $table->string('powertranz_hosted_page')->nullable();
            $table->string('powertranz_page_name')->nullable();
            $table->text('powertranz_details')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn([
                'powertranz_id',
                'powertranz_password', 
                'powertranz_hosted_page',
                'powertranz_page_name',
                'powertranz_details'
            ]);
        });
    }
};
