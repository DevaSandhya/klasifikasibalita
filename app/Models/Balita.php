<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'berat_badan',
        'tinggi_badan',
        'jenis_kelamin',
        'status_gizi',
        'tahun',
        'dataset'   // <-- tambahkan ini
    ];
}