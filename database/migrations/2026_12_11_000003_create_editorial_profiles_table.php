<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('editorial_profiles')) {
            Schema::create('editorial_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('badge_label')->default('LAYANAN REDAKSI');
                $table->string('hero_title')->default('Portal Keredaksian & Hak Jawab');
                $table->string('hero_subtitle')->default('TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut - 360°');

                $table->string('about_title')->default('Siapa Kami');
                $table->longText('about_content')->nullable();

                $table->text('vision')->nullable();
                $table->longText('mission')->nullable();

                $table->string('editorial_heading')->default('Keredaksian TIGAENAMPULUH.ONLINE');
                $table->string('chief_editor_label')->default('PEMIMPIN REDAKSI');
                $table->string('chief_editor_name')->default('Nama Pemimpin Redaksi');

                $table->string('team_label')->default('TIM REDAKSI & KORESPONDEN');
                $table->string('team_title')->default('Jurnalis & Kontributor Nusantara');
                $table->text('team_regions')->nullable();

                $table->string('office_label')->default('SEKRETARIAT REDAKSI');
                $table->text('office_address')->nullable();
                $table->string('office_email')->default('mediatigaenampuluh360@gmail.com');
                $table->string('office_phone')->nullable();

                $table->json('staff_members')->nullable();

                $table->string('guideline_title')->default('Pedoman Pemberitaan Media Siber');
                $table->longText('guideline_content')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('editorial_profiles');
    }
};
