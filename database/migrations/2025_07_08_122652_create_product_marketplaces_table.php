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
        Schema::create('product_marketplaces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('marketplace_id')->constrained()->cascadeOnDelete();

            $table->string('offer_id')->nullable();
            $table->string('category_id')->nullable();
            $table->decimal('price_coefficient', 8, 4)->nullable();

            $table->boolean('is_published')->default(false);
            $table->timestamp('last_published_at')->nullable();

            $table->timestamps();

            $table->unique(['product_id', 'marketplace_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_marketplaces');
    }
};
