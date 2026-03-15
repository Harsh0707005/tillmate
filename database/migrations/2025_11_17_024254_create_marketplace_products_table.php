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
        Schema::create('marketplace_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->text('description');
            $table->decimal('price', 10, 2)->default(0);
            $table->foreignId('category_id')->constrained('marketplace_categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->constrained('marketplace_subcategories')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('category_id');
            $table->index('subcategory_id');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_products');
    }
};
