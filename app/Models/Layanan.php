<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Penting: Import Str facade untuk Str::uuid()

class Layanan extends Model
{
    use HasFactory;

    // Nonaktifkan incrementing primary key
    public $incrementing = false;

    // Tentukan tipe primary key sebagai string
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
            // Mengisi kolom primary key dengan UUID baru
            $model->{$model->getKeyName()} = (string) Str::uuid();
        });
    }

    // Kolom yang bisa diisi secara massal
    protected $fillable = [
        'nama_layanan',
        'deskripsi',
    ];

    // Atau gunakan guarded jika lebih suka:
    // protected $guarded = [];
}