<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KampanyeDonasi;
use Exception;

class KampanyeController extends Controller
{
    /**
     * READ: Menampilkan semua program kampanye di halaman CRUD Admin
     */
    public function index()
    {
        try {
            // Ambil semua data kampanye dari database Oracle XE tanpa filter status
            $kampanyes = KampanyeDonasi::all();
        } catch (Exception $e) {
            // Fallback jika database bermasalah
            $kampanyes = collect([]);
        }

        // Diarahkan ke file view CRUD admin yang sudah kita pasang kemarin
        return view('admin.kampanye.index', compact('kampanyes'));
    }

    /**
     * CREATE: Menampilkan form tambah kampanye baru
     */
    public function create()
    {
        return view('admin.kampanye.create');
    }

    /**
     * STORE: Memproses penyimpanan kampanye baru ke Oracle XE
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_kampanye'    => 'required|string|max:255',
            'target_dana'       => 'required|numeric',
            'batas_waktu'       => 'required|date',
            'deskripsi_lengkap' => 'required',
        ]);

        try {
            KampanyeDonasi::create([
                'judul_kampanye'    => $request->judul_kampanye,
                'target_dana'       => $request->target_dana,
                'dana_terkumpul'    => 0,
                'batas_waktu'       => $request->batas_waktu,
                'deskripsi_lengkap' => $request->deskripsi_lengkap,
                'status_kampanye'   => 'Aktif',
                'penerima_donasi_id' => 1,
                'kategori'           => 'Umum',
            ]);

            return redirect()->route('kampanye.index')->with('success', 'Kampanye baru berhasil diterbitkan!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan ke Oracle XE: ' . $e->getMessage());
        }
    }

    /**
     * EDIT: Menampilkan halaman edit berdasarkan ID kampanye
     */
    public function edit($id)
    {
        try {
            $kampanye = KampanyeDonasi::findOrFail($id);
            return view('admin.kampanye.edit', compact('kampanye'));
        } catch (Exception $e) {
            return redirect()->route('kampanye.index')->with('error', 'Data kampanye tidak ditemukan!');
        }
    }

    /**
     * UPDATE: Memproses perubahan data kampanye di database Oracle XE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_kampanye'    => 'required|string|max:255',
            'target_dana'       => 'required|numeric',
            'batas_waktu'       => 'required|date',
            'deskripsi_lengkap' => 'required',
        ]);

        try {
            $kampanye = KampanyeDonasi::findOrFail($id);
            $kampanye->update([
                'judul_kampanye'    => $request->judul_kampanye,
                'target_dana'       => $request->target_dana,
                'batas_waktu'       => $request->batas_waktu,
                'deskripsi_lengkap' => $request->deskripsi_lengkap,
            ]);

            return redirect()->route('kampanye.index')->with('success', 'Kampanye berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * DESTROY: Menghapus data kampanye dari database Oracle XE
     */
    public function destroy($id)
    {
        try {
            $kampanye = KampanyeDonasi::findOrFail($id);
            $kampanye->delete();

            return redirect()->route('kampanye.index')->with('success', 'Kampanye berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->route('kampanye.index')->with('error', 'Gagal menghapus kampanye: ' . $e->getMessage());
        }
    }
}