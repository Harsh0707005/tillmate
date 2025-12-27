<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The database connection that should be used by the migration.
     */
    protected $connection = 'saleprosaas_landlord';
    
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('saleprosaas_landlord')->create('google_login_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('email');
            $table->string('tenant')->index(); // Index for faster tenant-specific lookups
            $table->string('google_id')->nullable();
            $table->timestamp('expires_at')->index(); // Index for cleanup queries
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('saleprosaas_landlord')->dropIfExists('google_login_tokens');
    }
};

