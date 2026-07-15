<?php

namespace App\Http\Controllers;

use App\Models\TransaksiDonasi;
use App\Models\KampanyeDonasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminVerifikasiController extends Controller
{
    

    public function index()
{
    // Mengambil transaksi terbaru dari Oracle XE
    $transaksi = TransaksiDonasi::with(['donatur', 'kampanyeDonasi'])->latest()->paginate(10);

    return view('admin.transaksi.index', compact('transaksi'));
}

    public function konfirmasiPembayaran($id) {
    DB::transaction(function () use ($id) {
        $transaksi = TransaksiDonasi::findOrFail($id);
        
        if ($transaksi->status_pembayaran === 'Menunggu') {
            $transaksi->update(['status_pembayaran' => 'Berhasil']);
            
            // Increment dana kampanye
            $transaksi->kampanyeDonasi()->increment('dana_terkumpul', $transaksi->nominal_donasi);
        }
    });

    return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi!');

    }
}
