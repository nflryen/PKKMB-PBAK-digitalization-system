<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasUuids;

    protected $table = 'presensi';

    protected $fillable = [
        'mahasiswa_id',
        'status',
        'waktu_scan',
    ];
}
