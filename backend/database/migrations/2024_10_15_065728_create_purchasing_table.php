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
        Schema::create('purchasing', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('quantity');
            $table->decimal('price', 10, 2);
            $table->string('type')->nullable();
            $table->unsignedBigInteger('id_product');
            $table->unsignedBigInteger('id_supplier');
            $table->timestamps();
            
            $table->foreign('id_product')->references('id')->on('product')->cascadeOnUpdate()->noActionOnDelete();
            $table->foreign('id_supplier')->references('id')->on('supplier')->cascadeOnUpdate()->noActionOnDelete();

            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchasing');
    }
};
