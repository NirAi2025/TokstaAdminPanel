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
        Schema::create('follow_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('following_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->tinyInteger('status')->default(0)->comment('0:Pending,1:Approved,2:Rejected')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_requests');
    }
};
