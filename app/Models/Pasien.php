<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';

    protected $fillable = [
        'nama_pasien',
        'alamat',
        'no_telp',
        'jenis_kelamin',
        'tanggal_lahir',
    ];
}
