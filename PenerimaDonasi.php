<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaDonasi extends Model
{
    protected $table = 'penerima_donasi';

    protected $fillable = ['nama_organisasi_individu', 'penanggung_jawab', 'nomor_telepon', 'email', 'alamat_lengkap', 'dokumen_legalitas', 'status_verifikasi'];

    // Relasi: Satu penerima donasi bisa memiliki banyak kampanye donasi
    public function kampanye() {
        return $this->hasMany(KampanyeDonasi::class, 'penerima_donasi_id');
    }
}
