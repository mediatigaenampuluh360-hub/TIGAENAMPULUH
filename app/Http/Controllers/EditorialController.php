<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EditorialProfile;
use Illuminate\Support\Facades\Schema;

class EditorialController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $profile = Schema::hasTable('editorial_profiles')
            ? EditorialProfile::first()
            : null;

        if (!$profile) {
            $profile = new EditorialProfile([
                'badge_label' => 'LAYANAN REDAKSI',
                'hero_title' => 'Portal Keredaksian & Hak Jawab',
                'hero_subtitle' => 'TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut - 360°',
                'about_title' => 'Siapa Kami',
                'about_content' => 'TIGAENAMPULUH.ONLINE adalah portal berita online yang menyajikan informasi terkini, akurat, dan berimbang dari seluruh Indonesia.',
                'vision' => '"Menjadi media digital terdepan di Indonesia yang terpercaya dan menghadirkan perspektif 360°."',
                'mission' => "Menyajikan berita berkualitas, berimbang, dan berintegritas.\nMengangkat cerita inspiratif daerah setiap hari.",
                'editorial_heading' => 'Keredaksian TIGAENAMPULUH.ONLINE',
                'chief_editor_label' => 'PEMIMPIN REDAKSI',
                'chief_editor_name' => 'Pemimpin Redaksi TIGAENAMPULUH',
                'team_label' => 'TIM REDAKSI & KORESPONDEN',
                'team_title' => 'Jurnalis & Kontributor Nusantara',
                'team_regions' => 'Sabang sampai Merauke',
                'office_label' => 'SEKRETARIAT REDAKSI',
                'office_address' => 'Perumahan Gren Arwiga Permai Blok C7 Nomor 24, RT 002 RW 011, Desa Pangulah Selatan, Kecamatan Kotabaru, Kabupaten KARAWANG',
                'office_email' => 'mediatigaenampuluh360@gmail.com',
                'guideline_title' => 'Pedoman Pemberitaan Media Siber & Hak Jawab',
                'guideline_content' => 'TIGAENAMPULUH.ONLINE tunduk pada UU Pers No. 40 Tahun 1999, Kode Etik Jurnalistik, dan Pedoman Pemberitaan Media Siber Dewan Pers.',
            ]);
        }

        return view('pages.keredaksian', compact('categories', 'profile'));
    }
}
