<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Loket extends Model
{
    use HasFactory;

    // Nama tabel secara eksplisit jika berbeda dari konvensi (misal: loket_antrian_lokets)
    // protected $table = 'loket_antrian_lokets'; // Tambahkan ini jika nama tabel Anda demikian

    public $incrementing = false;
    protected $primaryKey = 'loket_id'; // Pastikan ini ada dan benar

    protected $keyType = 'string';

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

    protected $fillable = [
        'kode_loket',
        'nama_loket',
        'status',
        // Tambahkan created_at dan updated_at jika Anda ingin bisa mass assign
        // 'created_at',
        // 'updated_at',
    ];

    /**
     * Relasi dengan model Antrian (hasMany).
     * Satu Loket bisa memiliki banyak Antrian.
     */
    public function antrians() // Ubah nama fungsi ke plural agar sesuai hasMany
    {
        // Parameter pertama: Nama model terkait (Antrian::class)
        // Parameter kedua (opsional): Foreign key di model Antrian (loket_id).
        //                    Laravel bisa menginferensi 'loket_id' dari nama model ini ('Loket').
        // Parameter ketiga (opsional): Local key (primary key) di model Loket (loket_id).
        //                    Ini bisa dihilangkan karena Anda sudah mendefinisikan $primaryKey di model Loket.
        return $this->hasMany(Antrian::class, 'loket_id');
    }
}