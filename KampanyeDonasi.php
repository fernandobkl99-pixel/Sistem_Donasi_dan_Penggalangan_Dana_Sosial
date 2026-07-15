<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KampanyeDonasi extends Model
{
    protected $table = 'kampanye_donasi';

    protected $fillable = ['penerima_donasi_id', 'verifikator_admin_id', 'judul_kampanye', 'kategori', 'deskripsi_lengkap', 'target_dana', 'dana_terkumpul', 'batas_waktu', 'status_kampanye', 'penerima_donasi_id', 'kategori',];

    // Relasi ke tabel Penerima Donasi (Sesuai Poin B rancangan Anda)
    public function penerimaDonasi() {
        return $this->belongsTo(PenerimaDonasi::class, 'penerima_donasi_id');
    }

    // Relasi ke tabel Admin
    public function verifikator() {
        return $this->belongsTo(Admin::class, 'verifikator_admin_id');
    }

    // Relasi ke tabel Transaksi Donasi (Sesuai Poin B rancangan Anda)
    public function transaksi() {
        return $this->hasMany(TransaksiDonasi::class, 'kampanye_donasi_id');
    }
}
