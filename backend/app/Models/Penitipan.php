<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penitipan extends Model
{
    use HasFactory;

    protected $table = 'hewan';
    protected $fillable = [
        'no_urut',
        'jenis',
        'nama_hewan',
        'nama_pemilik',
        'hp',
        'email',
        'waktu_masuk',
        'waktu_keluar',
        'biaya',
        'foto'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $date = date('ymd');
            $jenis = strtoupper(substr($model->jenis, 0, 3));
            $lastRecord = self::where('no_urut', 'like', "{$date}/{$jenis}/%")->orderBy('no_urut', 'desc')->first();
            
            $number = 1;
            if ($lastRecord) {
                $parts = explode('/', $lastRecord->no_urut);
                $number = intval(end($parts)) + 1;
            }
            
            $model->no_urut = "{$date}/{$jenis}/" . str_pad($number, 3, '0', STR_PAD_LEFT);
        });
    }
}