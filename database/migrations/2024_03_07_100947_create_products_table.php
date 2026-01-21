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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->nullable(); 
            $table->foreignId('category_id')->unsigned()->nullable()->references('id')->on('categories')->onDelete('cascade');
            $table->foreignId('parent_id')->unsigned()->nullable()->references('id')->on('categories')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('sku')->nullable();
            $table->longText('short_desc')->nullable();
            $table->longText('description')->nullable();
            $table->longText('additional_desc')->nullable();
            $table->string('slug')->nullable();
            $table->decimal('mrp', 10, 2)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->tinyInteger('is_active')->default(1)->comment('0:Inactive,1:Active')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
