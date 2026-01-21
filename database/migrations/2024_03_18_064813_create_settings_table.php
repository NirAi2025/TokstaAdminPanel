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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_number')->nullable();
            $table->text('term_and_condition')->nullable();
            $table->text('privacy_policy')->nullable();
            $table->text('payment_policy')->nullable();
            $table->text('about_us')->nullable();
            $table->text('term_and_condition_german')->nullable();
            $table->text('privacy_policy_german')->nullable();
            $table->text('about_us_german')->nullable();
            $table->text('payment_policy_german')->nullable();
            $table->decimal('vat', 10, 2)->default(0)->comment('in percentage');
            $table->decimal('shipping', 10, 2)->default(0)->comment('flat rate');
            $table->decimal('platform_fee', 10, 2)->default(0)->comment('in percentage');
            $table->decimal('addition_charges', 10, 2)->default(0)->comment('flat rate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
