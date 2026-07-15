<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDonasi extends Model
{
    protected $table = 'transaksi_donasi';

    protected $fillable = [
        'donatur_id', 'kampanye_donasi_id', 'nomor_invoice', 
        'nominal_donasi', 'metode_pembayaran', 'waktu_transaksi', 
        'status_pembayaran', 'pesan_dukungan'
    ];

    // 🟢 BARU: Tambahkan fungsi relasi donatur ini ke dalam model Anda
    public function donatur() 
    {
    return $this->belongsTo(Donatur::class, 'donatur_id');
    }

    // Fungsi relasi kampanye yang kemarin sudah ada
    public function kampanyeDonasi() 
    {
        return $this->belongsTo(KampanyeDonasi::class, 'kampanye_donasi_id');
    }
}
