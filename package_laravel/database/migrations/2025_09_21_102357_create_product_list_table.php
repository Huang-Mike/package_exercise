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
        Schema::create('productList', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 50);
            $table->string('product_describe', 255)->nullable();
            $table->string('price', 30)->nullable();
            $table->timestamp('release_date')->nullable();
            $table->timestamp('removal_date')->nullable();
            $table->unsignedInteger('tags_id')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productList');
    }
};
