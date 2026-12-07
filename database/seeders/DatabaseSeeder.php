<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Contact;
use App\Models\AdminActivity;
use App\Models\WebsiteSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin DonasiCare',
            'email' => 'admin@donasicare.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'avatar' => 'admin/images/avatars/01.png',
            'status' => 'active',
        ]);

        $adminStaff = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@donasicare.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '089876543210',
            'avatar' => 'admin/images/avatars/02.png',
            'status' => 'active',
        ]);

        $catPendidikan = Category::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
            'description' => 'Bantuan perlengkapan sekolah, beasiswa, dan renovasi madrasah/sekolah.',
            'icon' => 'bi-book-half',
            'is_active' => true,
        ]);

        $catKesehatan = Category::create([
            'name' => 'Kesehatan',
            'slug' => 'kesehatan',
            'description' => 'Bantuan operasi, obat-obatan, dan perawatan medis keluarga dhuafa.',
            'icon' => 'bi-heart-pulse-fill',
            'is_active' => true,
        ]);

        $catAir = Category::create([
            'name' => 'Air Bersih',
            'slug' => 'air-bersih',
            'description' => 'Pembangunan sumur bor dan instalasi filtrasi air bersih di pelosok desa.',
            'icon' => 'bi-droplet-fill',
            'is_active' => true,
        ]);

        $catBencana = Category::create([
            'name' => 'Tanggap Bencana',
            'slug' => 'tanggap-bencana',
            'description' => 'Bantuan tanggap darurat, tenda, makanan pokok, dan obat untuk korban bencana.',
            'icon' => 'bi-shield-exclamation',
            'is_active' => true,
        ]);

        $catYatim = Category::create([
            'name' => 'Yatim & Dhuafa',
            'slug' => 'yatim-dhuafa',
            'description' => 'Santunan rutin dan pemberdayaan anak-anak yatim piatu di panti asuhan.',
            'icon' => 'bi-people-fill',
            'is_active' => true,
        ]);

        $c1 = Campaign::create([
            'category_id' => $catPendidikan->id,
            'user_id' => $superAdmin->id,
            'title' => 'Beasiswa & Seragam Sekolah untuk 100 Anak Pesisir',
            'slug' => 'beasiswa-seragam-sekolah-anak-pesisir',
            'short_description' => 'Wujudkan mimpi ratusan anak nelayan untuk tetap bisa melanjutkan pendidikan layak.',
            'description' => 'Program pendidikan DonasiCare berfokus membantu anak-anak di daerah pesisir yang terancam putus sekolah. Donasi yang terkumpul akan dialokasikan untuk SPP, perlengkapan alat tulis, sepatu, dan seragam.',
            'target_amount' => 50000000,
            'collected_amount' => 38500000,
            'start_date' => now()->subDays(20),
            'end_date' => now()->addDays(40),
            'banner_image' => 'landing/images/causes1.jpg',
            'status' => 'active',
            'is_featured' => true,
        ]);

        $c2 = Campaign::create([
            'category_id' => $catAir->id,
            'user_id' => $superAdmin->id,
            'title' => 'Bangun Sumur Bor untuk Warga Dusun Kekeringan Gunungkidul',
            'slug' => 'bangun-sumur-bor-gunungkidul',
            'short_description' => 'Air bersih adalah hak dasar. Mari bantu ratusan KK yang harus berjalan 3 km demi air bersih.',
            'description' => 'Setiap musim kemarau, sumber mata air di dusun kering kerontang. Melalui kampanye ini, kita akan melakukan pengeboran sedalam 90 meter dan membangun toren penampungan air untuk dinikmati seluruh warga.',
            'target_amount' => 75000000,
            'collected_amount' => 62100000,
            'start_date' => now()->subDays(30),
            'end_date' => now()->addDays(30),
            'banner_image' => 'landing/images/causes2.jpg',
            'status' => 'active',
            'is_featured' => true,
        ]);

        $c3 = Campaign::create([
            'category_id' => $catKesehatan->id,
            'user_id' => $adminStaff->id,
            'title' => 'Bantu Operasi Jantung Dek Alif untuk Tersenyum Kembali',
            'slug' => 'bantu-operasi-jantung-dek-alif',
            'short_description' => 'Dek Alif (4 tahun) butuh tindakan operasi segera agar katup jantungnya kembali normal.',
            'description' => 'Dek Alif lahir dari keluarga buruh tani yang tidak memiliki simpanan biaya pengobatan non-BPJS dan akomodasi rumah sakit rujukan di provinsi. Uluran tangan Anda sangat berarti bagi kesembuhannya.',
            'target_amount' => 45000000,
            'collected_amount' => 45000000,
            'start_date' => now()->subDays(45),
            'end_date' => now()->subDays(2),
            'banner_image' => 'landing/images/causes3.jpg',
            'status' => 'completed',
            'is_featured' => false,
        ]);

        $c4 = Campaign::create([
            'category_id' => $catBencana->id,
            'user_id' => $superAdmin->id,
            'title' => 'Bantuan Logistik Cepat Tanggap Korban Erupsi & Lahar',
            'slug' => 'bantuan-logistik-cepat-tanggap-korban-erupsi',
            'short_description' => 'Pengadaan selimut, masker medis, makanan siap saji, dan posko kesehatan di pengungsian.',
            'description' => 'Ratusan jiwa mengungsi akibat peningkatan aktivitas vulkanik. DonasiCare mengirimkan tim relawan dan paket logistik langsung ke titik pengungsian.',
            'target_amount' => 100000000,
            'collected_amount' => 84250000,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(20),
            'banner_image' => 'landing/images/causes4.jpg',
            'status' => 'active',
            'is_featured' => true,
        ]);

        $c5 = Campaign::create([
            'category_id' => $catYatim->id,
            'user_id' => $adminStaff->id,
            'title' => 'Santunan Pangan & Kasih Sayang 50 Anak Panti Asuhan Kasih Bunda',
            'slug' => 'santunan-pangan-kasih-sayang-panti-asuhan',
            'short_description' => 'Penuhi kebutuhan nutrisi dan perlengkapan asrama adik-adik yatim piatu.',
            'description' => 'Setiap rupiah donasi Anda akan diwujudkan dalam paket beras, susu, lauk bergizi, dan kasur tidur yang layak di panti asuhan.',
            'target_amount' => 30000000,
            'collected_amount' => 18900000,
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(55),
            'banner_image' => 'landing/images/causes5.jpg',
            'status' => 'active',
            'is_featured' => false,
        ]);

        $donationsData = [
            ['DNC-20261101', $c1->id, 'Budi Santoso', 'budi.santoso@gmail.com', '081211112222', 1500000, 'BCA Transfer', 'verified', 'Semoga adik-adik bisa sekolah dengan semangat!', false, now()->subDays(18)],
            ['DNC-20261102', $c1->id, 'Hamba Allah', 'anonymous1@gmail.com', '081233334444', 5000000, 'Mandiri Transfer', 'verified', 'Ikhlas lillahi ta\'ala', true, now()->subDays(17)],
            ['DNC-20261103', $c2->id, 'Ahmad Fauzi', 'ahmad.fauzi@yahoo.com', '081355556666', 2500000, 'BRI Transfer', 'verified', 'Semoga sumur bor lekas mengalirkan air jernih', false, now()->subDays(15)],
            ['DNC-20261104', $c2->id, 'Dewi Lestari', 'dewi.lestari@gmail.com', '081277778888', 1000000, 'BNI Transfer', 'verified', 'Sehat selalu untuk seluruh warga dusun', false, now()->subDays(12)],
            ['DNC-20261105', $c3->id, 'Dr. Hendra Gunawan', 'hendra.gunawan@medika.org', '081199990000', 10000000, 'BCA Transfer', 'verified', 'Semoga operasi dek Alif berjalan sukses dan lancar', false, now()->subDays(10)],
            ['DNC-20261106', $c4->id, 'PT Berkah Sejahtera Mandiri', 'csr@berkahmandiri.co.id', '081288889999', 25000000, 'Mandiri Transfer', 'verified', 'Bantuan CSR kepedulian erupsi untuk warga terdampak', false, now()->subDays(8)],
            ['DNC-20261107', $c4->id, 'Rina Anggraini', 'rina.anggraini@gmail.com', '085712345678', 750000, 'QRIS', 'verified', 'Doa terbaik untuk saudara di pengungsian', false, now()->subDays(6)],
            ['DNC-20261108', $c5->id, 'Indra Pratama', 'indra.pratama@gmail.com', '081987654321', 2000000, 'BSI Transfer', 'verified', 'Semoga berkah untuk panti asuhan', false, now()->subDays(3)],
            ['DNC-20261109', $c1->id, 'Maya Safitri', 'maya.safitri@gmail.com', '082122223333', 1000000, 'BCA Transfer', 'pending', 'Sudah transfer via m-BCA mohon dicek admin', false, null],
            ['DNC-20261110', $c2->id, 'Rahmat Hidayat', 'rahmat.h@gmail.com', '085644445555', 1500000, 'Mandiri Transfer', 'pending', 'Bukti transfer terlampir mohon verifikasi', false, null],
            ['DNC-20261111', $c4->id, 'Siti Khodijah', 'siti.k@gmail.com', '087811113333', 500000, 'BRI Transfer', 'pending', 'Semoga segera sampai ke posko', false, null],
        ];

        foreach ($donationsData as $item) {
            Donation::create([
                'donation_code' => $item[0],
                'campaign_id' => $item[1],
                'donor_name' => $item[2],
                'donor_email' => $item[3],
                'donor_phone' => $item[4],
                'amount' => $item[5],
                'payment_method' => $item[6],
                'payment_proof' => 'admin/images/gallery/01.png',
                'status' => $item[7],
                'message' => $item[8],
                'is_anonymous' => $item[9],
                'verified_at' => $item[10],
                'verified_by' => $item[10] ? $superAdmin->id : null,
            ]);
        }

        Event::create([
            'title' => 'Bakti Sosial & Pemeriksaan Kesehatan Gratis Lansia',
            'slug' => 'bakti-sosial-pemeriksaan-kesehatan-lansia',
            'description' => 'Pemeriksaan tensi, gula darah, kolesterol, dan konsultasi dokter umum gratis untuk warga lansia.',
            'location' => 'Balai Warga RW 05, Desa Sukamaju',
            'event_date' => now()->addDays(14)->setTime(8, 0),
            'banner_image' => 'landing/images/events1.jpg',
            'target_volunteers' => 30,
            'status' => 'upcoming',
        ]);

        Event::create([
            'title' => 'Aksi Tanam 1.000 Pohon Mangrove di Pesisir Utara',
            'slug' => 'aksi-tanam-mangrove-pesisir-utara',
            'description' => 'Cegah abrasi pantai dan rawat ekosistem laut bersama komunitas relawan DonasiCare.',
            'location' => 'Pantai Tirang, Semarang',
            'event_date' => now()->addDays(28)->setTime(6, 30),
            'banner_image' => 'landing/images/events2.jpg',
            'target_volunteers' => 50,
            'status' => 'upcoming',
        ]);

        Contact::create([
            'name' => 'Bambang Soediro',
            'email' => 'bambang.s@perusahaan.co.id',
            'phone' => '081234445555',
            'subject' => 'Kolaborasi Program CSR Yayasan',
            'message' => 'Halo tim DonasiCare, kami dari perwakilan CSR perusahaan ingin mendiskusikan peluang kerja sama penyaluran beasiswa pendidikan tahun 2026.',
            'status' => 'unread',
        ]);

        Contact::create([
            'name' => 'Wulandari',
            'email' => 'wulan.dari@gmail.com',
            'phone' => '087799991111',
            'subject' => 'Pertanyaan Menjadi Relawan Lapangan',
            'message' => 'Apakah mahasiswa tingkat akhir bisa mendaftar menjadi relawan tetap untuk program respon darurat bencana?',
            'status' => 'read',
        ]);

        AdminActivity::create([
            'user_id' => $superAdmin->id,
            'action' => 'Verifikasi Donasi',
            'module' => 'Donasi',
            'description' => 'Memverifikasi donasi DNC-20261106 senilai Rp 25.000.000 dari PT Berkah Sejahtera Mandiri.',
            'ip_address' => '127.0.0.1',
        ]);

        AdminActivity::create([
            'user_id' => $superAdmin->id,
            'action' => 'Buat Kampanye',
            'module' => 'Kampanye',
            'description' => 'Menerbitkan kampanye baru: Beasiswa & Seragam Sekolah untuk 100 Anak Pesisir.',
            'ip_address' => '127.0.0.1',
        ]);

        AdminActivity::create([
            'user_id' => $adminStaff->id,
            'action' => 'Update Status Kampanye',
            'module' => 'Kampanye',
            'description' => 'Mengubah status kampanye Bantu Operasi Jantung Dek Alif menjadi Completed.',
            'ip_address' => '127.0.0.1',
        ]);

        $settings = [
            ['app_name', 'DonasiCare', 'general'],
            ['app_tagline', 'Platform Donasi & Kebaikan Terpercaya', 'general'],
            ['app_email', 'info@donasicare.com', 'general'],
            ['app_phone', '+62 812-3456-7890', 'general'],
            ['app_address', 'Jl. Kebaikan Bersama No. 45, Jakarta Selatan', 'general'],
            ['about_title', 'Membangun Harapan Melalui Kebaikan Nyata', 'about'],
            ['about_description', 'DonasiCare adalah platform filantropi digital modern yang menghubungkan jutaan orang baik dengan mereka yang membutuhkan secara amanah, transparan, dan terukur.', 'about'],
            ['vision', 'Menjadi lembaga filantropi digital terdepan di Indonesia yang mewujudkan pemerataan kesejahteraan sosial dan kemanusiaan.', 'about'],
            ['mission', '1. Memudahkan masyarakat berdonasi dengan cepat, aman, dan transparan.\n2. Menyalurkan bantuan tepat sasaran kepada penerima manfaat.\n3. Mengembangkan program pemberdayaan berkelanjutan di bidang pendidikan, kesehatan, dan bencana.', 'about'],
            ['bank_name', 'Bank Central Asia (BCA)', 'payment'],
            ['bank_account_number', '123-456-7890', 'payment'],
            ['bank_account_name', 'Yayasan DonasiCare Indonesia', 'payment'],
        ];

        foreach ($settings as $s) {
            WebsiteSetting::set($s[0], $s[1], $s[2]);
        }
    }
}