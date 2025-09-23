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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Reference to central tenants table (string id per stancl/tenancy default)
            $table->string('tenant_id');

            // Wallet this transaction affects
            $table->unsignedBigInteger('wallet_id');

            // Money field stored as decimal(18,2)
            $table->decimal('amount', 18, 2); // positive for credit, negative for debit

            // Optional currency code (ISO 4217) - should match wallet by default
            $table->string('currency', 3)->default('USD');

            // Status: pending, processing, completed, failed, canceled etc.
            $table->string('status', 32)->default('pending');

            // Type: credit, debit, refund, adjustment, etc.
            $table->string('type', 32);

            // Optional metadata
            $table->string('reference')->nullable();
            $table->text('description')->nullable();
            $table->json('meta')->nullable();

            // Actor (who initiated) - may be a tenant user id/email or system
            $table->string('initiated_by')->nullable();

            $table->timestamps();

            $table->index(['tenant_id', 'wallet_id']);
            $table->index(['status', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
