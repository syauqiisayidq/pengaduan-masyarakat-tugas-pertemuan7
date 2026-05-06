<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    protected $fillable = [
        'nama',
        'nomor_ktp',
        'nomor_kk',
        'jenis_kelamin',
        'alamat'
    ];
}
