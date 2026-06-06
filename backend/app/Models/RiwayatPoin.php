<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class RiwayatPoin extends Model
{
    use HasUuids;

    protected $table = 'riwayat_poin';

    protected $fillable = [
        'mahasiswa_id',
        'penindak_id',
        'jenis_poin',
        'jumlah_poin',
        'alasan',
    ];
}
