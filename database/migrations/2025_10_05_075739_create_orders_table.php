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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('user_id')->unsigned()->nullable()->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('coupon_id')->unsigned()->nullable()->references('id')->on('coupons')->onDelete('cascade');
            $table->foreignId('address_id')->unsigned()->nullable()->references('id')->on('user_addresses')->onDelete('cascade');
            $table->string('coupon_code')->nullable();
            $table->string('coupon_discount_type')->comment('1:Flat,2:percentage')->nullable();
            $table->decimal('coupon_discount', 10, 2)->nullable();
            $table->decimal('coupon_discount_upto', 10, 2)->nullable();
            $table->decimal('vat', 10, 2)->nullable();
            $table->decimal('shipping_cost', 10, 2)->nullable();
            $table->decimal('platform_fee', 10, 2)->nullable();
            $table->decimal('addition_charges', 10, 2)->nullable();
            $table->json('addresses')->nullable();
            $table->string('payment_method')->nullable()->comment('1:COD,2:Stripe');
            $table->string('order_status')->default(0)->comment('0:Order Pending,1:Order Placed,2:Order Shipped,3:Order Delivered,4:Order Cancelled,5:Order Returned')->nullable();
            $table->string('return_status')->default(null)->comment('1:Requested,2:Approved,3:Rejected')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
