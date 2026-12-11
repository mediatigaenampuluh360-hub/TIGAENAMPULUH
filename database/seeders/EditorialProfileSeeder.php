<?php

namespace Database\Seeders;

use App\Models\EditorialProfile;
use Illuminate\Database\Seeder;

class EditorialProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (EditorialProfile::count() > 0) {
            return;
        }

        EditorialProfile::create([
            'badge_label' => 'LAYANAN REDAKSI',
            'hero_title' => 'Portal Keredaksian & Hak Jawab',
            'hero_subtitle' => 'TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut - 360°',
            'about_title' => 'Siapa Kami',
            'about_content' => "TIGAENAMPULUH.ONLINE adalah portal berita digital modern Indonesia yang hadir untuk menyajikan informasi terkini, akurat, berimbang, dan terpercaya dari seluruh penjuru tanah air. Kami berkomitmen menjadi rujukan informasi publik dengan jurnalisme yang profesional, independen, dan berintegritas.\n\nMengusung filosofi 360° — Semua Sudut, ruang redaksi kami tidak hanya memotret dinamika dari Jakarta, tetapi juga menghadirkan suara dari Sabang sampai Merauke, dari pemerintah sampai rakyat, serta ruang dialog berimbang dari pro sampai kontra.",
            'vision' => '"Menjadi media digital terdepan di Indonesia yang terpercaya, independen, dan menghadirkan perspektif 360° demi kemajuan bangsa dari Sabang sampai Merauke."',
            'mission' => "Menyajikan berita berkualitas, akurat, berimbang, dan berintegritas.\nMengangkat cerita inspiratif daerah setiap hari serta melawan hoaks melalui 360 Cek Fakta.\nMembuka ruang dialog publik yang sehat melalui 360 Opini dengan dua sudut pandang berbeda.",
            'editorial_heading' => 'Keredaksian TIGAENAMPULUH.ONLINE',
            'chief_editor_label' => 'PEMIMPIN REDAKSI',
            'chief_editor_name' => 'Pemimpin Redaksi TIGAENAMPULUH',
            'team_label' => 'TIM REDAKSI & KORESPONDEN',
            'team_title' => 'Jurnalis & Kontributor Nusantara',
            'team_regions' => 'Karawang, Jakarta, Jawa Barat, Sumatera, Kalimantan, Sulawesi, Maluku, hingga Papua.',
            'office_label' => 'SEKRETARIAT REDAKSI',
            'office_address' => 'Perumahan Gren Arwiga Permai Blok C7 Nomor 24, RT 002 RW 011, Desa Pangulah Selatan, Kecamatan Kotabaru, Kabupaten KARAWANG',
            'office_email' => 'mediatigaenampuluh360@gmail.com',
            'office_phone' => '0812-1487-0716',
            'staff_members' => [
                ['role' => 'Pemimpin Umum', 'name' => 'Pemimpin Umum TIGAENAMPULUH', 'region' => 'Karawang / Nasional'],
                ['role' => 'Redaktur Pelaksana', 'name' => 'Redaktur Pelaksana 360°', 'region' => 'Meja Redaksi Pusat'],
                ['role' => 'Koordinator Liputan Daerah', 'name' => 'Koordinator Liputan Nusantara', 'region' => 'Sabang – Merauke'],
            ],
            'guideline_title' => 'Pedoman Pemberitaan Media Siber & Hak Jawab',
            'guideline_content' => "Kemerdekaan berpendapat, kemerdekaan berekspresi, dan kemerdekaan pers adalah hak asasi manusia yang dilindungi Pancasila, Undang-Undang Dasar 1945, dan Deklarasi Universal Hak Asasi Manusia PBB. Dalam menjalankan tugas jurnalistik, seluruh wartawan dan redaksi TIGAENAMPULUH.ONLINE berpedoman pada Undang-Undang Nomor 40 Tahun 1999 tentang Pers, Kode Etik Jurnalistik, serta Pedoman Pemberitaan Media Siber yang ditetapkan oleh Dewan Pers.\n\nSetiap warga, instansi, atau pihak yang merasa dirugikan atas suatu pemberitaan berhak mengajukan Hak Jawab, Hak Koreksi, dan ralat secara tertulis disertai data pendukung ke email resmi mediatigaenampuluh360@gmail.com. Redaksi wajib melayani dan menayangkan hak jawab secara proporsional serta transparan.",
        ]);
    }
}
