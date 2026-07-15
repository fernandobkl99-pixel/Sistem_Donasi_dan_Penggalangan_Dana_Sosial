<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PenerimaDonasi;
use App\Models\Admin;
use App\Models\KampanyeDonasi;
use App\Models\Donatur;

class KampanyeDonasiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Admin (Ubah jadi firstOrCreate)
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@donasi.com'],
            [
                'nama_admin' => 'Budi Verifikator',
                'password' => bcrypt('password123'),
                'role_level' => 'Verifikator'
            ]
        );

        // 2. Buat Data Penerima Donasi (Ubah jadi firstOrCreate)
        $penerima = PenerimaDonasi::firstOrCreate(
            ['email' => 'peduli@sesama.org'],
            [
                'nama_organisasi_individu' => 'Yayasan Peduli Sesama',
                'penanggung_jawab' => 'Andi Wijaya',
                'nomor_telepon' => '081234567890',
                'alamat_lengkap' => 'Jl. Merdeka No. 10, Jakarta',
                'status_verifikasi' => true
            ]
        );

        // 3. Buat Data Donatur Dummy
        $donatur = Donatur::firstOrCreate(
            ['email' => 'donatur@test.com'],
            [
                'nama_donatur' => 'Donatur Anonim',
                'nomor_telepon' => '089988776655'
            ]
        );

        // 4. BUAT 3 DATA KAMPANYE DONASI BERSTATUS 'AKTIF'

        // Kampanye Jenis 1
        KampanyeDonasi::firstOrCreate(
            ['judul_kampanye' => 'Bantu Renovasi Sekolah Pelosok yang Roboh'],
            [
                'penerima_donasi_id' => $penerima->id,
                'verifikator_admin_id' => $admin->id,
                'kategori' => 'Pendidikan',
                'deskripsi_lengkap' => 'Sekolah Dasar di desa terpencil membutuhkan uluran tangan kita karena atapnya roboh akibat badai.',
                'target_dana' => 50000000,
                'dana_terkumpul' => 0,
                'batas_waktu' => now()->addMonths(2),
                'status_kampanye' => 'Aktif',
            ]
        );

        // Kampanye Jenis 2
        KampanyeDonasi::firstOrCreate(
            ['judul_kampanye' => 'Sedekah Pangan Lansia Dhuafa Sebatangkara'],
            [
                'penerima_donasi_id' => $penerima->id,
                'verifikator_admin_id' => $admin->id,
                'kategori' => 'Sosial',
                'deskripsi_lengkap' => 'Salurkan bantuan paket sembako nutrisi harian untuk lansia dhuafa prasejahtera yang hidup mandiri dan sebatangkara di pelosok daerah.',
                'target_dana' => 25000000,
                'dana_terkumpul' => 11250000,
                'batas_waktu' => now()->addMonths(1),
                'status_kampanye' => 'Aktif',
            ]
        );

        // Kampanye Jenis 3
        KampanyeDonasi::firstOrCreate(
            ['judul_kampanye' => 'Emergency Darurat! Pengadaan Ambulans Gratis'],
            [
                'penerima_donasi_id' => $penerima->id,
                'verifikator_admin_id' => $admin->id,
                'kategori' => 'Kesehatan',
                'deskripsi_lengkap' => 'Program patungan bersama untuk pengadaan unit mobil layanan medis keliling darurat dan gratis bagi masyarakat rentan miskin kota.',
                'target_dana' => 75000000,
                'dana_terkumpul' => 15000000,
                'batas_waktu' => now()->addMonths(3),
                'status_kampanye' => 'Aktif',
            ]
        );
    }
}