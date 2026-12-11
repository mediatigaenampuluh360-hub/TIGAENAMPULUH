<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\ContactSetting;
use App\Models\Message;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Models\Subscriber;
use App\Models\SubscriptionPlan;
use App\Models\Visit;
use Illuminate\Database\Seeder;

class AdminPanelDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Contact Settings
        if (ContactSetting::count() === 0) {
            ContactSetting::create([
                'office_name' => 'Redaksi TIGAENAMPULUH.ONLINE',
                'address' => 'Perumahan Gren Arwiga Permai Blok C7 Nomor 24, RT 002 RW 011, Desa Pangulah Selatan, Kecamatan Kotabaru, Kabupaten KARAWANG',
                'phone' => '(021) 3600-0360',
                'whatsapp' => '0812-1487-0716',
                'email' => 'mediatigaenampuluh360@gmail.com',
                'instagram' => 'https://instagram.com/tigaenampuluhcom',
                'tiktok' => 'https://tiktok.com/@tigaenampuluhcom',
                'twitter' => 'https://x.com/tigaenampuluh',
                'youtube' => 'https://youtube.com/@tigaenampuluhcom',
                'about_text' => 'TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut - 360°. Dari Sabang sampai Merauke, dari pemerintah sampai rakyat, dari pro sampai kontra.',
            ]);
        }

        // 2. Banners
        if (Banner::count() === 0) {
            Banner::create([
                'title' => 'Launching Resmi TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut 360°',
                'position' => 'homepage',
                'link_url' => '/',
                'is_active' => true,
                'starts_at' => now(),
            ]);
            Banner::create([
                'title' => 'Pasang Iklan & Advertorial di TIGAENAMPULUH.ONLINE',
                'position' => 'sidebar',
                'link_url' => '/keredaksian',
                'is_active' => true,
                'starts_at' => now(),
            ]);
        }

        // 3. Payment Methods
        $qris = PaymentMethod::firstOrCreate(
            ['code' => 'QRIS-360'],
            [
                'name' => 'QRIS Nasional (Semua E-Wallet & Mobile Banking)',
                'account_number' => 'ID360000001',
                'account_name' => 'PT TIGAENAMPULUH MEDIA NUSANTARA',
                'instructions' => 'Scan QRIS melalui aplikasi bank atau e-wallet Anda.',
                'is_active' => true,
            ]
        );
        $mandiri = PaymentMethod::firstOrCreate(
            ['code' => 'MANDIRI-VA'],
            [
                'name' => 'Transfer Bank Mandiri',
                'account_number' => '1860036036001',
                'account_name' => 'PT TIGAENAMPULUH MEDIA NUSANTARA',
                'instructions' => 'Transfer sesuai nominal tagihan dan unggah bukti transaksi.',
                'is_active' => true,
            ]
        );

        // 4. Subscription Plans
        $monthly = SubscriptionPlan::firstOrCreate(
            ['slug' => 'paket-bulanan-360'],
            [
                'name' => 'Paket Bulanan 360°',
                'price' => 29000,
                'duration_days' => 30,
                'description' => 'Akses penuh liputan mendalam, arsip 360 Opini, dan buletin pagi bebas iklan.',
                'is_active' => true,
            ]
        );
        $yearly = SubscriptionPlan::firstOrCreate(
            ['slug' => 'paket-tahunan-360'],
            [
                'name' => 'Paket Tahunan 360°',
                'price' => 290000,
                'duration_days' => 365,
                'description' => 'Hemat 2 bulan! Akses penuh seluruh konten premium TIGAENAMPULUH.ONLINE selama 1 tahun.',
                'is_active' => true,
            ]
        );

        // 5. Sample Subscribers
        $sub1 = Subscriber::firstOrCreate(
            ['email' => 'andi.pratama@example.id'],
            [
                'name' => 'Andi Pratama',
                'phone' => '081234567890',
                'subscription_plan_id' => $yearly->id,
                'status' => 'active',
                'started_at' => now()->subDays(12),
                'expired_at' => now()->addDays(353),
            ]
        );
        $sub2 = Subscriber::firstOrCreate(
            ['email' => 'siti.rahma@example.id'],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081398765432',
                'subscription_plan_id' => $monthly->id,
                'status' => 'active',
                'started_at' => now()->subDays(3),
                'expired_at' => now()->addDays(27),
            ]
        );

        // 6. Sample Payment Transactions
        PaymentTransaction::firstOrCreate(
            ['invoice_number' => 'INV-360-202612-001'],
            [
                'subscriber_id' => $sub1->id,
                'subscription_plan_id' => $yearly->id,
                'payment_method_id' => $mandiri->id,
                'amount' => 290000,
                'status' => 'paid',
                'paid_at' => now()->subDays(12),
                'notes' => 'Pembayaran langganan tahunan terverifikasi.',
            ]
        );
        PaymentTransaction::firstOrCreate(
            ['invoice_number' => 'INV-360-202612-002'],
            [
                'subscriber_id' => $sub2->id,
                'subscription_plan_id' => $monthly->id,
                'payment_method_id' => $qris->id,
                'amount' => 29000,
                'status' => 'paid',
                'paid_at' => now()->subDays(3),
                'notes' => 'Pembayaran QRIS berhasil.',
            ]
        );

        // 7. Sample Messages / Reader Feedback & Ratings
        if (Message::count() === 0) {
            Message::create([
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.id',
                'phone' => '081244556677',
                'subject' => 'Apresiasi Rubrik 360 Daerah',
                'message' => 'Sangat suka dengan rubrik 360 Daerah yang mengangkat cerita inspiratif dari Indonesia Timur. Terus pertahankan sudut pandang yang berimbang!',
                'rating' => 5,
                'is_read' => false,
            ]);
            Message::create([
                'name' => 'Maria Latuconsina',
                'email' => 'maria.l@example.id',
                'phone' => '082199887766',
                'subject' => 'Usulan Liputan UMKM Pesisir',
                'message' => 'Tampilan TIGAENAMPULUH.ONLINE sangat bersih dan enak dibaca. Mohon liputan rutin tentang UMKM maritim dan cek fakta harian.',
                'rating' => 5,
                'is_read' => false,
            ]);
            Message::create([
                'name' => 'Rizky Hidayat',
                'email' => 'rizky.h@example.id',
                'phone' => '085211223344',
                'subject' => 'Suka Format 360 Opini Pro & Kontra',
                'message' => 'Format 2 sudut pandang dalam satu artikel sangat membantu pembaca memahami isu secara objektif.',
                'rating' => 5,
                'is_read' => true,
            ]);
        }

        // 8. Initial Visit Logs for Today & This Month
        if (Visit::count() === 0) {
            $samplePaths = [
                ['/', 'TIGAENAMPULUH.ONLINE — Beranda'],
                ['/category/nasional', 'Kanal Nasional'],
                ['/category/daerah', 'Kanal Daerah'],
                ['/category/opini', 'Kanal Opini'],
                ['/category/tekno', 'Kanal Tekno'],
                ['/post/pemerataan-pembangunan-indonesia-proyek-pusat-dan-kebutuhan-daerah', 'Berita Utama 360 Nasional'],
                ['/post/360-cek-fakta-tautan-bantuan-tunai-whatsapp-tanpa-syarat', '360 Cek Fakta'],
            ];

            for ($i = 0; $i < 24; $i++) {
                $pick = $samplePaths[$i % count($samplePaths)];
                Visit::create([
                    'path' => $pick[0],
                    'page_title' => $pick[1],
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'TIGAENAMPULUH Web Reader',
                    'visited_at' => now()->subMinutes($i * 15),
                ]);
            }
        }
    }
}
