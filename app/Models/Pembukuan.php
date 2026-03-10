<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembukuan extends Model
{
    protected $table = 'pembukuan';

    protected $fillable = [
        'tanggal',
        'jenis_transaksi',
        'kategori',
        'jumlah',
        'keterangan',
    ];
}
