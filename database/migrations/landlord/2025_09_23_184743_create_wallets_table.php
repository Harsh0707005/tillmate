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
        Schema::create('wallets', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Reference to central tenants table (string id per stancl/tenancy default)
            $table->string('tenant_id');

            // Current balance stored as decimal(18,2)
            $table->decimal('balance', 18, 2)->default(0);

            // Optional currency code (ISO 4217)
            $table->string('currency', 3)->default('USD');

            $table->timestamps();

            $table->index('tenant_id');
            $table->unique('tenant_id'); // One wallet per tenant
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
