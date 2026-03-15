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
        Schema::create('marketplace_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('merchant_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('total_price', 10, 2)->default(0);
            $table->string('status')->default('PENDING'); // PENDING, IN_TRANSIT, DELIVERED, CANCELLED
            $table->boolean('read_by_superadmin')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('product_id');
            $table->index('tenant_id');
            $table->index('merchant_id');
            $table->index('status');
            $table->index('read_by_superadmin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_orders');
    }
};
