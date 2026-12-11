<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('editorial_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('editorial_profiles', 'chief_editor_photo')) {
                $table->string('chief_editor_photo')->nullable()->after('chief_editor_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('editorial_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('editorial_profiles', 'chief_editor_photo')) {
                $table->dropColumn('chief_editor_photo');
            }
        });
    }
};
