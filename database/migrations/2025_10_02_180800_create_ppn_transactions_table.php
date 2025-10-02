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
        Schema::create('ppn_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('merchant_id'); // The merchant who purchased
            $table->string('ppn_type'); // Gift Card, Mobile Topup, SIM
            $table->string('transaction_id'); // PPN transaction ID
            $table->string('product_name');
            $table->string('product_code');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->json('ppn_response')->nullable(); // Full PPN API response
            $table->json('gift_card_details')->nullable(); // Gift card specific data
            $table->json('topup_details')->nullable(); // Topup specific data
            $table->json('sim_details')->nullable(); // SIM specific data
            $table->string('status')->default('completed'); // completed, pending, failed, refunded
            $table->timestamp('transaction_date');
            $table->timestamps();
            
            // Indexes
            $table->index(['merchant_id', 'created_at']);
            $table->index(['ppn_type', 'status']);
            $table->index('transaction_id');
            $table->index('sale_id');
            
            // Note: Foreign key constraints will be added later if needed
            // due to multi-tenant architecture
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppn_transactions');
    }
};