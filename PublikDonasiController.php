<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\KampanyeDonasi; 
use App\Models\TransaksiDonasi;

class PublikDonasiController extends Controller
{
    /**
     * Halaman Utama: Menampilkan semua kampanye yang Aktif
     */
    public function index(Request $request)
    {
        // Tangkap kata kunci pencarian dari input user
        $search = $request->input('search');

        try {
            // Buat query dasar untuk kampanye yang aktif
            $query = KampanyeDonasi::where('status_kampanye', 'Aktif');

            // Jika user mengetikkan sesuatu di kolom pencarian, filter berdasarkan judul
            if (!empty($search)) {
                $query->where('judul_kampanye', 'LIKE', '%' . $search . '%');
            }

            $kampanyes = $query->get();

            // Skenario 1: Database sukses terkoneksi tapi isinya kosong
            if ($kampanyes->isEmpty() && empty($search)) {
                $kampanyes = collect([]);
            }
        } catch (\Exception $e) {
            // Skenario 2: Oracle down/terjadi error relasi, return collection kosong agar halaman tidak crash
            $kampanyes = collect([]);
        }

        return view('publik.kampanye.index', compact('kampanyes', 'search'));
    }

    /**
     * Menampilkan halaman form donasi (Simulasi Transaksi)
     */
    public function tampilkanFormDonasi(Request $request)
    {
        $kampanye_id = $request->query('kampanye_id');

        // Mengambil data dari database Oracle XE menggunakan find()
        $kampanye = KampanyeDonasi::find($kampanye_id);

        // Jika kampanye tidak ditemukan, kembalikan ke halaman utama publik
        if (!$kampanye) {
            return redirect()->route('home')->with('error', 'Kampanye tidak ditemukan.');
        }

        return view('publik.transaksi.index', compact('kampanye')); 
    }

    /**
     * Memproses data donasi dari form
     */
    public function prosesDonasi(Request $request)
    {
        $request->validate([
            'kampanye_donasi_id' => 'required',
            'nama_donatur'       => 'required',
            'email_donatur'      => 'required|email',
            'nominal_donasi'     => 'required|numeric',
        ]);

        // 1. Ambil atau Buat rekam data master akun di tabel donaturs berdasarkan email
        $donatur = Donatur::firstOrCreate(
            ['email' => $request->email_donatur],
            [
                'nama_donatur'   => $request->nama_donatur,
                'nomor_telepon'  => null,
            ]
        );

        // 2. DIUBAH DI SINI: Menyimpan 'nama_donatur' secara permanen langsung di dalam record transaksi.
        // Cara ini mengunci nama donatur per detik transaksi, berperilaku independen seperti 'pesan_dukungan'.
        TransaksiDonasi::create([
            'donatur_id'           => $donatur->id,
            'kampanye_donasi_id'   => $request->kampanye_donasi_id,
            'nama_donatur'         => $request->nama_donatur, // <-- Perubahan Kunci Pengaman Nama Mandiri
            'nomor_invoice'        => 'INV-' . strtoupper(Str::random(8)),
            'nominal_donasi'       => $request->nominal_donasi,
            'metode_pembayaran'    => 'Transfer',
            'waktu_transaksi'      => now(),
            'status_pembayaran'    => 'Menunggu',
            'pesan_dukungan'       => $request->pesan_dukungan ?? 'Tidak meninggalkan pesan', 
        ]);

        // 3. Alihkan ke halaman terima kasih 
        return redirect()->route('donasi.sukses')->with([
            'nominal' => $request->nominal_donasi,
            'metode'  => 'Transfer Bank'
        ]);
    }
}