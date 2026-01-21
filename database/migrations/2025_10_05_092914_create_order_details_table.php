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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('order_id')->unsigned()->nullable()->references('id')->on('orders')->onDelete('cascade');
            $table->foreignId('product_id')->unsigned()->nullable()->references('id')->on('products')->onDelete('cascade');
            $table->integer('quantity')->default(1)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('order_status')->default(1)->comment('1:Order Placed,2:Order Shipped,3:Order Delivered,4:Order Cancelled,5:Order Returned')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
