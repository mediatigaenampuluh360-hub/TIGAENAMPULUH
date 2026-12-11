<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'access_level')) {
                $table->string('access_level')->default('free')->after('status');
            }
            if (!Schema::hasColumn('posts', 'author_name')) {
                $table->string('author_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('posts', 'image_caption')) {
                $table->string('image_caption')->nullable()->after('image');
            }
            if (!Schema::hasColumn('posts', 'video_file')) {
                $table->string('video_file')->nullable()->after('image_caption');
            }
            if (!Schema::hasColumn('posts', 'video_url')) {
                $table->string('video_url')->nullable()->after('video_file');
            }
            if (!Schema::hasColumn('posts', 'video_caption')) {
                $table->string('video_caption')->nullable()->after('video_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $cols = ['access_level', 'author_name', 'image_caption', 'video_file', 'video_url', 'video_caption'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('posts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
