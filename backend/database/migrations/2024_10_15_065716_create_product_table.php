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
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('code', 20)->unique();
            $table->string('description', 200);
            $table->string('img', 100);
            $table->unsignedBigInteger('id_category');
            $table->timestamps();
            
            $table->foreign('id_category')->references('id')->on('category')->cascadeOnUpdate()->noActionOnDelete();

            $table->engine = 'InnoDB';
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
