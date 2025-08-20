<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Penting: Import Str facade

class Antrian extends Model
{
    use HasFactory;

    // Nama tabel secara eksplisit jika berbeda dari konvensi (misal: loket_antrian_antrians)
    // protected $table = 'loket_antrian_antrians'; // Tambahkan ini jika nama tabel Anda demikian

    // Nonaktifkan incrementing primary key
    public $incrementing = false;

    // Tentukan tipe primary key sebagai string
    protected $keyType = 'string';

    // Tentukan nama kolom primary key
    protected $primaryKey = 'antrian_id';

    /**
     * The "booted" method of the model.
     * Untuk menggenerate UUID secara otomatis saat membuat record baru.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            // Pastikan tidak ada nilai yang sudah ada sebelum mengisi UUID
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'nomor_antrian',
        'loket_id',
        'layanan_id',
        'nama_pemohon',
        'tanggal',
        'status',
        'waktu_ambil',
        'waktu_panggil',
        'waktu_selesai',
    ];

    // Penambahan casts untuk kolom tanggal/waktu
    protected $casts = [
        'tanggal' => 'date',
        'waktu_ambil' => 'datetime',
        'waktu_panggil' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Relasi dengan model Loket (belongsTo).
     * Antrian ini dimiliki oleh satu Loket.
     */
    public function loket()
    {
        // Parameter pertama: Nama model terkait (Loket::class)
        // Parameter kedua (opsional): Foreign key di model Antrian (loket_id).
        //                   Laravel bisa menginferensi 'loket_id' jika nama fungsi 'loket' dan FK 'loket_id'.
        //                   Tapi lebih eksplisit lebih baik jika ada potensi ambiguitas.
        // Parameter ketiga (opsional): Owner key (primary key) di model Loket (loket_id).
        //                    Ini bisa dihilangkan karena Anda sudah mendefinisikan $primaryKey di model Loket.
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    /**
     * Relasi dengan model Layanan (belongsTo).
     * Antrian ini terkait dengan satu Layanan.
     */
    public function layanan()
    {
        // Di sini Anda sudah benar.
        // Parameter kedua: foreign key di model Antrian ('layanan_id')
        // Parameter ketiga: primary key di model Layanan ('layanan_id')
        return $this->belongsTo(Layanan::class, 'layanan_id', 'layanan_id');
    }
}