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
        Schema::create('order_detail', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->unsignedBigInteger('id_product');
            $table->unsignedBigInteger('id_order');
            $table->timestamps();

            $table->foreign('id_product')->references('id')->on('product')->cascadeOnUpdate()->noActionOnDelete();
            $table->foreign('id_order')->references('id')->on('order')->cascadeOnUpdate()->noActionOnDelete();

            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_detail');
    }
};
