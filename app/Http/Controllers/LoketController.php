<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class LoketController extends Controller
{
     public function index()
    {
        // Eager load 'antrians' dan tambahkan constraint WHERE untuk status 'dipanggil'
        $loket = Loket::with(['antrians' => function($query) {
            $query->where('status', 'dipanggil')
                  ->orderBy('waktu_panggil', 'asc'); // Opsional: Urutkan berdasarkan waktu panggil terlama jika ada beberapa yang 'dipanggil'
        }])->get();

        // dd($loket); // Anda bisa uncomment ini untuk melihat data yang sudah terfilter

        return view('admin.loket', compact('loket'));
    }

    public function store(Request $request)
    {
        // Validasi data yang masuk
        

        // Simpan data loket baru
        $loket = new Loket();
        // Karena loket_id adalah UUID dan di-generate di booted method model,
        // kita tidak perlu mengisinya secara manual di sini.
         $loket->loket_id = $request->kode_loket;
        $loket->kode_loket = $request->kode_loket;
        $loket->nama_loket = $request->nama_loket;
        $loket->status = $request->status;
        $loket->save();

        // Redirect kembali ke halaman manajemen loket dengan pesan sukses
        return redirect()->route('loket')->with('success', 'Loket berhasil ditambahkan!');
    }

    public function update(Request $request, Loket $loket)
    {
        

        
        $loket->kode_loket = $request->kode_loket;
        $loket->nama_loket = $request->nama_loket;
        $loket->status = $request->status;
        $loket->save(); // Menyimpan perubahan ke database

        // Redirect kembali ke halaman manajemen loket dengan pesan sukses
        return redirect()->route('loket')->with('success', 'Loket berhasil diperbarui!');
    }

    public function destroy(Loket $loket)
    {
        try {
            // Cek apakah ada antrian yang masih terkait dengan loket ini
            if ($loket->antrians()->exists()) {
                return redirect()->back()->with('error', 'Loket ini tidak dapat dihapus karena masih memiliki antrian terkait. Harap selesaikan atau hapus antrian yang terhubung terlebih dahulu.');
            }

            $loket->delete();
            return redirect()->back()->with('success', 'Loket berhasil dihapus!');
        } catch (QueryException $e) {
            // Tangani error database, misalnya foreign key constraint violation
            // Ini akan menangkap error seperti 'Cannot delete or update a parent row: a foreign key constraint fails'
            if (str_contains($e->getMessage(), 'foreign key constraint fails')) {
                 return redirect()->back()->with('error', 'Gagal menghapus loket. Mungkin ada data lain yang terkait dengan loket ini di database.');
            }
            return redirect()->back()->with('error', 'Gagal menghapus loket: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Tangani error umum lainnya
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus loket: ' . $e->getMessage());
        }
    }

}
