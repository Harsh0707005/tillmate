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
        Schema::create('tillmate_to_ppn_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('tenant_id');
            $table->unsignedBigInteger('wallet_id');
            $table->unsignedBigInteger('batch_id')->nullable();

            $table->decimal('amount', 18, 2);
            $table->string('currency', 3)->default('USD');

            $table->boolean('isHoldTransaction')->default(false);

            $table->enum('status', ['pending', 'processing', 'cancelled', 'completed'])->default('pending');

            $table->timestamps();

            $table->index(['tenant_id', 'wallet_id']);
            $table->index(['status']);

            // If your app enforces FKs at the landlord level, uncomment the FKs below.
            // Keeping them commented avoids migration order issues if referenced tables vary across installs.
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onUpdate('cascade')->onDelete('cascade');
            // $table->foreign('wallet_id')->references('id')->on('wallets')->onUpdate('cascade')->onDelete('cascade');
            // $table->foreign('batch_id')->references('id')->on('batches')->onUpdate('cascade')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tillmate_to_ppn_transactions');
    }
};


