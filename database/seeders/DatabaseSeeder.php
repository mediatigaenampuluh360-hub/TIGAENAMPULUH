<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Keep or create official Redaksi admin user
        $admin = User::updateOrCreate(
            ['email' => 'redaksi@tigaenampuluh.com'],
            [
                'name' => 'Redaksi TIGAENAMPULUH',
                'password' => bcrypt('media360@2026'),
            ]
        );

        // Reset categories & posts cleanly for TIGAENAMPULUH.ONLINE launch
        Schema::disableForeignKeyConstraints();
        Post::truncate();
        Category::truncate();
        Schema::enableForeignKeyConstraints();

        // 7 Official Menus of TIGAENAMPULUH.ONLINE
        $categoriesData = [
            ['name' => 'Nasional', 'slug' => 'nasional'],
            ['name' => 'Daerah', 'slug' => 'daerah'],
            ['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup'],
            ['name' => 'Tekno', 'slug' => 'tekno'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi'],
            ['name' => 'Opini', 'slug' => 'opini'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
        ];

        $catMap = [];
        foreach ($categoriesData as $cat) {
            $created = Category::create($cat);
            $catMap[$cat['slug']] = $created->id;
        }

        // 10 Official Launching Articles covering all 7 Menus & 5 Rubrik Khas 360°
        $articles = [
            [
                'category' => 'nasional',
                'title' => 'Pemerataan Pembangunan Indonesia: Antara Proyek Strategis Pusat dan Suara Kebutuhan Warga Daerah',
                'slug' => 'pemerataan-pembangunan-indonesia-proyek-pusat-dan-kebutuhan-daerah',
                'image' => 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=1400&auto=format&fit=crop',
                'views_count' => 1420,
                'hours_ago' => 2,
                'content' => <<<'HTML'
<p><strong>JAKARTA</strong> — Pembangunan infrastruktur dan konektivitas antarwilayah kembali menjadi sorotan utama dalam agenda nasional Indonesia. Dari ujung barat di Aceh hingga kawasan timur di Maluku dan Papua, harapan publik bertumpu pada satu pertanyaan besar: sejauh mana pertumbuhan pembangunan benar-benar terasa merata di seluruh pelosok negeri?</p>
<h3>Sudut Pandang Pemerintah Pusat</h3>
<p>Dari sudut pandang pemerintah pusat, percepatan proyek strategis nasional—mulai dari pelabuhan logistik, jaringan jalan trans-pulau, hingga perluasan akses internet—merupakan fondasi penting untuk menekan biaya distribusi barang. Selama ini, tingginya ongkos logistik menjadi salah satu penyebab utama perbedaan harga kebutuhan pokok antara wilayah barat dan timur Indonesia.</p>
<h3>Suara Warga dan Pelaku Usaha Daerah</h3>
<p>Namun, jika dilihat dari kacamata warga dan pelaku usaha di daerah, pembangunan fisik berskala besar perlu diimbangi dengan penguatan infrastruktur dasar. Di banyak kabupaten kepulauan dan pedalaman, akses transportasi penghubung antardesa, pasokan listrik yang stabil, fasilitas kesehatan primer, serta jaringan air bersih masih menjadi kebutuhan paling mendesak sehari-hari.</p>
<blockquote>"Kunci pemerataan terletak pada sinkronisasi antara visi strategis pemerintah pusat dan kebutuhan riil masyarakat di tingkat akar rumput dari Sabang sampai Merauke."</blockquote>
<p>Pengamat kebijakan publik menilai proyek besar akan memberi dampak ekonomi maksimal apabila terhubung langsung dengan sentra produksi lokal seperti pertanian, perikanan, dan UMKM daerah. Dengan memotret pembangunan dari semua sudut, ruang dialog publik yang sehat dapat mendorong kebijakan yang lebih tepat sasaran bagi seluruh rakyat Indonesia.</p>
HTML,
            ],
            [
                'category' => 'daerah',
                'title' => 'Dari Pesisir Maluku ke Etalase Nusantara: Cara Mama-Mama Nelayan Mengolah Hasil Laut Tembus Pasar Digital',
                'slug' => '360-daerah-mama-mama-nelayan-maluku-tembus-pasar-digital',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 1180,
                'hours_ago' => 4,
                'content' => <<<'HTML'
<p><strong>AMBON (360 DAERAH)</strong> — Pagi baru saja merekah di pesisir Maluku ketika para perempuan pesisir mulai memilah ikan cakalang dan hasil tangkapan segar yang baru diturunkan dari perahu nelayan. Dulu, ikan-ikan ini hanya dijual mentah di pasar setempat dengan harga yang sangat bergantung pada cuaca dan jumlah pembeli hari itu.</p>
<p>Kini, wajah usaha kecil di pesisir itu perlahan berubah. Berawal dari kelompok usaha bersama yang digagas ibu-ibu rumah tangga setempat, hasil tangkapan laut diolah menjadi aneka produk bernilai tambah seperti abon ikan cakalang, sambal roa, dan ikan asap vakum yang tahan kirim hingga ke luar pulau.</p>
<p>Tantangan terbesar mereka pada awalnya bukan pada rasa, melainkan kemasan, perizinan pangan, dan pemasaran. Berbekal pelatihan pendampingan UMKM serta pemanfaatan media sosial dan lokapasar daring, produk olahan dari timur Indonesia ini kini rutin menerima pesanan dari Jakarta, Surabaya, Makassar, hingga Kalimantan.</p>
<blockquote>Kisah mama-mama pesisir ini membuktikan: ketika akses informasi, pengemasan modern, dan logistik terbuka, karya warga daerah mampu bersaing sejajar di panggung nasional.</blockquote>
HTML,
            ],
            [
                'category' => 'gaya-hidup',
                'title' => 'Demam Kedai Kopi Lokal dan Gaya Hidup Slow Living: Cara Anak Muda Kota Merawat Ruang Temu',
                'slug' => 'demam-kedai-kopi-lokal-dan-gaya-hidup-slow-living',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 965,
                'hours_ago' => 5,
                'content' => <<<'HTML'
<p><strong>BANDUNG</strong> — Di tengah ritme kerja perkotaan yang serba cepat dan lekat dengan layar gawai, kedai kopi lokal dengan konsep hangat dan tidak terburu-buru semakin digemari anak muda Indonesia. Dari kopi tubruk klasik hingga seduh manual biji kopi Nusantara seperti Gayo, Toraja, Flores, dan Sunda, secangkir kopi kini menjadi bagian dari gaya hidup <em>slow living</em>.</p>
<p>Menariknya, kebangkitan kedai kopi independen tidak lagi hanya terjadi di Jakarta atau Bandung, melainkan menjamur hingga ke kota-kota kabupaten di seluruh Indonesia. Banyak pemilik kedai sengaja memanfaatkan rumah lama atau sudut pasar tradisional sebagai ruang kreatif yang ramah bagi pekerja lepas, komunitas buku, hingga diskusi lintas generasi.</p>
<p>Fenomena ini membawa dampak positif berlapis: selain memberi ruang jeda bagi kesehatan mental masyarakat urban, permintaan terhadap biji kopi lokal turut menggerakkan ekonomi petani kopi di berbagai sentra penghasil kopi tanah air.</p>
HTML,
            ],
            [
                'category' => 'tekno',
                'title' => '[CEK FAKTA] Beredar Tautan Pencairan Bantuan Tunai Pemerintah via WhatsApp Tanpa Syarat? Ini Penelusurannya',
                'slug' => '360-cek-fakta-tautan-bantuan-tunai-whatsapp-tanpa-syarat',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 1690,
                'hours_ago' => 5,
                'content' => <<<'HTML'
<p><strong>TIM CEK FAKTA TIGAENAMPULUH</strong> — Beredar pesan berantai di aplikasi WhatsApp dan unggahan media sosial yang menyebutkan bahwa pemerintah membuka pendaftaran bantuan langsung tunai (BLT) secara mendadak melalui sebuah tautan singkat. Penerima pesan diminta mengisi nama lengkap, nomor HP aktif, hingga kode OTP Telegram/WhatsApp untuk mencairkan dana.</p>
<h3>Hasil Penelusuran: SALAH / PENIPUAN (PHISHING)</h3>
<ol>
<li><strong>Bukan Situs Resmi Pemerintah:</strong> Tautan yang beredar tidak menggunakan domain resmi pemerintah Indonesia (<code>.go.id</code>), melainkan domain tiruan yang dirancang untuk mencuri data pribadi.</li>
<li><strong>Mekanisme Resmi Tidak Meminta Kode OTP:</strong> Penyaluran bantuan sosial pemerintah selalu mengacu pada basis data resmi Kementerian Sosial (DTKS) dan dapat dicek secara mandiri melalui portal resmi <code>cekbansos.kemensos.go.id</code> atau aplikasi Cek Bansos—tidak pernah meminta kode OTP ataupun PIN perbankan.</li>
<li><strong>Risiko Pengambilalihan Akun:</strong> Memasukkan nomor telepon dan kode verifikasi (OTP) pada situs tiruan berisiko membuat akun WhatsApp, Telegram, hingga mobile banking korban diambil alih pelaku penipuan.</li>
</ol>
<blockquote><strong>Kesimpulan 360 Cek Fakta:</strong> Pesan pencairan bantuan tunai lewat tautan tidak resmi di WhatsApp adalah <strong>HOAKS bermodus phishing</strong>. Jangan klik tautan mencurigakan dan jangan pernah bagikan kode OTP kepada siapa pun.</blockquote>
HTML,
            ],
            [
                'category' => 'opini',
                'title' => 'Kecerdasan Buatan (AI) di Dunia Kerja Indonesia: Lompatan Produktivitas atau Ancaman Bagi Pekerja?',
                'slug' => '360-opini-ai-di-dunia-kerja-indonesia-pro-dan-kontra',
                'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 1310,
                'hours_ago' => 6,
                'content' => <<<'HTML'
<p><strong>360 OPINI (2 SUDUT PANDANG)</strong> — Perkembangan kecerdasan buatan (<em>Artificial Intelligence</em> / AI) kini mulai mengubah cara kerja berbagai industri di Indonesia—mulai dari media, perbankan, pemasaran digital, layanan pelanggan, hingga pendidikan. Berikut dua sudut pandang berbeda untuk melihat isu ini secara utuh:</p>
<h3>Sudut Pandang 1 (Pro): AI Sebagai Akselerator Produktivitas & Daya Saing UMKM</h3>
<p>Bagi para pendukung adopsi teknologi, AI bukan pengganti manusia, melainkan alat bantu (<em>co-pilot</em>) yang mempercepat pekerjaan repetitif. Di Indonesia yang didominasi jutaan pelaku UMKM, AI justru membuka akses teknologi yang dulu hanya bisa dinikmati perusahaan besar. Pelaku usaha kecil kini bisa menyusun materi promosi, menganalisis tren penjualan, dan melayani pelanggan 24 jam dengan biaya jauh lebih efisien.</p>
<h3>Sudut Pandang 2 (Kontra/Kritis): Risiko Penyempitan Lapangan Kerja & Kesenjangan Digital</h3>
<p>Di sisi lain, kalangan serikat pekerja dan pemerhati ketenagakerjaan mengingatkan bahwa transisi teknologi tanpa perlindungan yang matang berisiko menggerus pekerjaan tingkat pemula (<em>entry-level</em>), terutama di sektor administrasi dan <em>customer service</em>. Tanpa program pelatihan ulang (<em>reskilling</em>) yang merata hingga daerah, manfaat AI dikhawatirkan hanya dinikmati kelompok terdidik di kota besar.</p>
<blockquote><strong>Sudut Pandang Pembaca 360°:</strong> Menurut Anda, apakah Indonesia sudah siap menghadapi gelombang AI di dunia kerja?</blockquote>
HTML,
            ],
            [
                'category' => 'ekonomi',
                'title' => 'Menjaga Daya Beli dan Harga Pangan: Membedah Rantai Pasok dari Petani hingga Meja Makan Warga',
                'slug' => 'menjaga-daya-beli-dan-harga-pangan-rantai-pasok-indonesia',
                'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 890,
                'hours_ago' => 7,
                'content' => <<<'HTML'
<p><strong>JAKARTA</strong> — Fluktuasi harga bahan pangan pokok selalu menjadi isu paling dekat dengan keseharian masyarakat. Ketika harga beras, cabai, atau minyak goreng naik di pasar tradisional, dampaknya langsung terasa pada pengeluaran rumah tangga.</p>
<p>Di sisi hilir, konsumen berharap pemerintah mampu menjaga stabilitas harga melalui operasi pasar dan pengawasan distribusi. Namun di sisi hulu, para petani kerap menghadapi tantangan berbeda: mulai dari biaya pupuk, cuaca ekstrem, hingga panjangnya rantai tengkulak yang membuat margin keuntungan petani tetap tipis meski harga di pasar melonjak.</p>
<p>Para ekonom menegaskan bahwa stabilitas pangan tidak cukup dijawab dengan langkah jangka pendek semata. Transparansi data stok nasional, modernisasi gudang pendingin (<em>cold storage</em>), kerja sama perdagangan antardaerah, dan dukungan pembiayaan bagi petani lokal menjadi kunci agar harga tetap ramah di kantong pembeli sekaligus menyejahterakan produsen di lapangan.</p>
HTML,
            ],
            [
                'category' => 'daerah',
                'title' => 'Perpustakaan Apung di Pedalaman Kalimantan: Menjaga Nyala Literasi Anak-Anak Tepian Sungai',
                'slug' => '360-daerah-perpustakaan-apung-pedalaman-kalimantan',
                'image' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 740,
                'hours_ago' => 9,
                'content' => <<<'HTML'
<p><strong>PONTIANAK (360 DAERAH)</strong> — Di wilayah pedalaman yang jalur utamanya masih berupa aliran sungai, akses terhadap buku bacaan anak sering kali menjadi barang langka. Kondisi itulah yang menggerakkan sekelompok relawan muda dan guru honorer di Kalimantan untuk mengubah perahu kayu sederhana menjadi perpustakaan apung.</p>
<p>Setiap akhir pekan, perahu yang memuat ratusan buku cerita bergambar, ensiklopedia sains, hingga buku keterampilan itu menyusuri dermaga-dermaga kecil di tepian sungai. Begitu suara mesin perahu terdengar dari kejauhan, anak-anak desa berlarian menuju tepi sungai dengan wajah antusias.</p>
<p>Dari sebuah perahu kecil di pedalaman, semangat gotong royong ini mengingatkan kita bahwa masa depan pendidikan Indonesia tidak hanya ditentukan oleh gedung megah di kota besar, tetapi juga oleh kepedulian nyata yang menjangkau anak-anak di pelosok tanah air.</p>
HTML,
            ],
            [
                'category' => 'nasional',
                'title' => '[360 VIDEO 60 DETIK] Transisi Transportasi Hijau di Kota Besar Indonesia: Sudah Siapkah Infrastruktur Kita?',
                'slug' => '360-video-transisi-transportasi-hijau-kota-besar-indonesia',
                'image' => 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 830,
                'hours_ago' => 11,
                'content' => <<<'HTML'
<p><strong>TIM VIDEO TIGAENAMPULUH (360 VIDEO — 60 DETIK)</strong> — Kemacetan dan polusi udara masih menjadi pekerjaan rumah besar kota-kota besar Indonesia. Berikut rangkuman visual 60 detik dari sudut pandang pemerintah sekaligus pengalaman warga komuter sehari-hari:</p>
<table>
<thead><tr><th>Detik</th><th>Fokus Visual</th><th>Ringkasan Narasi</th></tr></thead>
<tbody>
<tr><td><strong>00:00–00:10</strong></td><td>Kemacetan pagi & bus listrik</td><td>Polusi udara makin disorot. Apakah transportasi hijau Indonesia sudah siap?</td></tr>
<tr><td><strong>00:10–00:28</strong></td><td>Armada bus listrik, MRT/LRT & SPKLU</td><td>Pemerintah pusat dan pemda mulai memperluas armada bus listrik dan integrasi angkutan massal.</td></tr>
<tr><td><strong>00:28–00:46</strong></td><td>Warga menunggu feeder & trotoar</td><td>Di sisi warga, angkutan pengumpan dari permukiman dan trotoar ramah pejalan kaki masih belum merata.</td></tr>
<tr><td><strong>00:46–01:00</strong></td><td>Logo 360° TIGAENAMPULUH.ONLINE</td><td>Kunci transisi hijau: nyaman, terjangkau, dan mudah diakses dari depan rumah warga.</td></tr>
</tbody>
</table>
HTML,
            ],
            [
                'category' => 'tekno',
                'title' => 'Keamanan Data Pribadi di Era Ekonomi Digital: Mengapa Literasi Keamanan Siber Kini Jadi Kebutuhan Dasar',
                'slug' => 'keamanan-data-pribadi-era-ekonomi-digital-indonesia',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 680,
                'hours_ago' => 14,
                'content' => <<<'HTML'
<p><strong>JAKARTA</strong> — Transaksi perbankan digital, belanja daring, hingga layanan administrasi publik berbasis aplikasi telah membuat aktivitas masyarakat Indonesia semakin praktis. Namun di balik kemudahan tersebut, ancaman kebocoran data pribadi dan kejahatan siber berbasis rekayasa sosial terus meningkat.</p>
<p>Dari sisi regulasi, penerapan Undang-Undang Pelindungan Data Pribadi (UU PDP) menjadi tonggak penting yang mewajibkan penyelenggara sistem elektronik menjaga kerahasiaan data pengguna secara ketat. Meski demikian, pakar keamanan siber menegaskan pertahanan terbaik tetap dimulai dari kesadaran pengguna: mengaktifkan autentikasi dua faktor (2FA), memakai kata sandi unik, dan tidak sembarangan memasang berkas <code>.apk</code> dari pesan tidak dikenal.</p>
HTML,
            ],
            [
                'category' => 'olahraga',
                'title' => 'Membaca Peta Pembinaan Atlet Daerah: Mengapa Banyak Talenta Olahraga Indonesia Lahir dari Luar Ibu Kota',
                'slug' => 'peta-pembinaan-atlet-daerah-talenta-olahraga-indonesia',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=1000&auto=format&fit=crop',
                'views_count' => 795,
                'hours_ago' => 16,
                'content' => <<<'HTML'
<p><strong>MAKASSAR</strong> — Sejarah prestasi olahraga Indonesia di kancah regional maupun dunia mencatat fakta menarik: sebagian besar atlet berprestasi—mulai dari bulu tangkis, angkat besi, atletik, sepak bola, hingga dayung—justru lahir dan ditempa dari daerah-daerah di luar pusat ibu kota.</p>
<p>Di berbagai penjuru tanah air, mulai dari pelosok Sulawesi, Maluku, Nusa Tenggara, Sumatra, hingga pedalaman Jawa dan Papua, bakat-bakat alami tumbuh dari klub kecil dan lapangan sederhana. Namun keterbatasan fasilitas latihan berstandar internasional, akses <em>sport science</em>, serta kompetisi berjenjang di tingkat provinsi masih menjadi pekerjaan rumah bersama.</p>
<p>Para pelatih daerah berharap pemetaan bakat (<em>talent scouting</em>) dijalankan secara berkelanjutan sejak usia sekolah agar regenerasi prestasi olahraga Indonesia semakin kokoh dari Sabang sampai Merauke.</p>
HTML,
            ],
        ];

        foreach ($articles as $item) {
            Post::create([
                'category_id' => $catMap[$item['category']],
                'user_id' => $admin->id,
                'title' => $item['title'],
                'slug' => $item['slug'],
                'content' => $item['content'],
                'image' => $item['image'],
                'status' => 'published',
                'published_at' => now()->subHours($item['hours_ago']),
                'views_count' => $item['views_count'],
            ]);
        }
    }
}
