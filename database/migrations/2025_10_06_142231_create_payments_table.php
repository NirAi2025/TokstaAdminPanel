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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('user_id')->unsigned()->nullable()->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('order_id')->unsigned()->nullable()->references('id')->on('orders')->onDelete('cascade');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('generated_order_id')->nullable();
            $table->string('intent_id')->nullable();
            $table->json('order_token')->nullable();
            $table->json('payment_token')->nullable();
            $table->json('refund_token')->nullable();
            $table->string('status')->default(1)->comment('1:Pending,2:Paid,3:Failed,4:Cancelled,5:Refunded')->nullable();
            $table->string('payment_method')->default(1)->comment('1:Stripe')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
