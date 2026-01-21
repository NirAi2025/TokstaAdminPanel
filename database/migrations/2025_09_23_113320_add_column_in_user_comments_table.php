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
        Schema::table('user_comments', function (Blueprint $table) {
            $table->foreignId('reel_id')->unsigned()->nullable()->after('feed_with_post_id')->references('id')->on('reels')->onDelete('cascade');
            $table->foreignId('parent_id')->unsigned()->nullable()->after('reel_id')->references('id')->on('user_comments')->onDelete('cascade');
            $table->tinyInteger('comment_type')->comment('1:Feed With Post,2:Reel')->nullable()->after('comment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_comments', function (Blueprint $table) {
            $table->dropForeign(['reel_id']);
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['reel_id', 'parent_id', 'comment_type']);
        });
    }
};
