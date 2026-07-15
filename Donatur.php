<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    // Hubungkan ke nama tabel fisik Anda di Oracle
    protected $table = 'donaturs'; 

    protected $fillable = ['nama_donatur', 'email', 'nomor_telepon'];

    // Relasi: Satu donatur bisa melakukan banyak transaksi donasi
    public function transaksi() {
        return $this->hasMany(TransaksiDonasi::class, 'donatur_id');
    }
}
