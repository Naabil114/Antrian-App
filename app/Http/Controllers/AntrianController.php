<?php
namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use App\Models\Layanan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Events\AntrianSelesai;
use App\Events\AntrianDipanggil;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
  public function antrian()
  {
    $antrian = Antrian::with('layanan', 'loket')->whereDate('created_at', now())->orderBy('antrian_id')->get();
    return view('admin.antrian', compact('antrian'));
  }

 

public function panggil($id)
{
    $antrian = Antrian::findOrFail($id);

    // Cek apakah sudah ada antrian yang sedang dipanggil di loket ini
    $sudahDipanggil = Antrian::where('loket_id', $antrian->loket_id)
        ->where('status', 'dipanggil')
        ->exists();

    if ($sudahDipanggil) {
        return back()->with('error', 'Masih ada antrian yang sedang dipanggil di loket ini. Harap selesaikan terlebih dahulu.');
    }

    // Update status jadi dipanggil
    $antrian->update([
        'status' => 'dipanggil',
        'waktu_panggil' => now(),
    ]);

    // Broadcast event
    broadcast(new AntrianDipanggil($antrian))->toOthers(); // ⬅ WAJIB ADA

    return back()->with('success', 'Antrian berhasil dipanggil.');
}



 public function selesai($antrian_id)
{
    $antrian = Antrian::where('antrian_id', $antrian_id)->firstOrFail();
    $antrian->update([
        'status' => 'selesai',
        'waktu_selesai' => now(),
    ]);

    broadcast(new AntrianSelesai($antrian->loket_id))->toOthers();

    return back();
}

  public function layar()
  {
    return view('layar.index');
  }


  public function ambilForm()
{
    $layanans = Layanan::all();
    $lokets = Loket::where('status', 'aktif')->get();
    return view('antrian.ambil', compact('layanans', 'lokets'));
}


  public function ambil(Request $request)
{
    $loket = $request->input('loket_id'); // misalnya A, B, dst.

    // Gunakan transaksi untuk mencegah race condition
    return DB::transaction(function () use ($request, $loket) {
        // Ambil nomor terakhir hari ini dengan penguncian
        $last = Antrian::whereDate('created_at', now())
            ->where('loket_id', $loket)
            ->lockForUpdate() // Mengunci baris untuk mencegah race condition
            ->orderByDesc('created_at')
            ->first();

        // Tentukan nomor berikutnya
        if ($last) {
            $lastNomor = intval(substr($last->nomor_antrian, 1));
            $nextNomor = $lastNomor + 1;
        } else {
            $nextNomor = 1;
        }

        // Format nomor antrian
        $formatNomor = strtoupper($loket) . str_pad($nextNomor, 4, '0', STR_PAD_LEFT);

        // Cek apakah nomor antrian sudah ada (tambahan pengaman)
        $existing = Antrian::where('nomor_antrian', $formatNomor)
            ->whereDate('created_at', now())
            ->exists();

        if ($existing) {
            // Jika nomor sudah ada, coba lagi dengan nomor berikutnya
            $nextNomor++;
            $formatNomor = strtoupper($loket) . str_pad($nextNomor, 4, '0', STR_PAD_LEFT);
        }

        // Simpan ke database
        $antrian = Antrian::create([
            'antrian_id' => Str::uuid(),
            'nomor_antrian' => $formatNomor,
            'loket_id' => $loket,
            'layanan_id' => $request->layanan_id ?? null,
            'nama_pemohon' => $request->nama_pemohon ?? null,
            'tanggal' => now()->toDateString(),
            'status' => 'menunggu',
            'waktu_ambil' => now(),
        ]);

        return view('antrian.ambil-sukses', ['antrian' => $antrian]);
    });
}

  public function resetAntrian()
    {
        try {
            // Option 1: Menggunakan truncate (lebih cepat, mereset auto-increment ID)
            // HATI-HATI: Truncate akan menghapus SEMUA data tanpa memicu event model
            DB::statement('SET FOREIGN_KEY_CHECKS = 0'); // Nonaktifkan foreign key checks sementara (jika ada)
            Antrian::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS = 1'); // Aktifkan kembali foreign key checks

            // Option 2: Menggunakan delete (lebih lambat, memicu event model, tidak mereset auto-increment ID)
            // Antrian::query()->delete(); 

            return redirect()->back()->with('success', 'Semua data antrian berhasil direset!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mereset antrian: ' . $e->getMessage());
        }
    }

}
