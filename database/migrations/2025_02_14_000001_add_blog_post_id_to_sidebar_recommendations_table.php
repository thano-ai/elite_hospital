<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sidebar_recommendations', function (Blueprint $table) {
            $table->foreignId('blog_post_id')->nullable()->after('id')->constrained('blog_posts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sidebar_recommendations', function (Blueprint $table) {
            $table->dropForeign(['blog_post_id']);
        });
    }
};
