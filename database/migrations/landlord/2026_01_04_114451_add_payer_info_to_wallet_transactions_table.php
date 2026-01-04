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
        Schema::connection('saleprosaas_landlord')->table('wallet_transactions', function (Blueprint $table) {
            $table->string('payer_name')->nullable()->after('initiated_by');
            $table->string('payer_email')->nullable()->after('payer_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('saleprosaas_landlord')->table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn(['payer_name', 'payer_email']);
        });
    }
};
