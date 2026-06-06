<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasUuids;

    protected $table = 'mahasiswa'; // <--- Ini yang mencegah jadi 'mahasiswas'
    protected $fillable = [
        'nim', 'nama_lengkap', 'gugus_id', 'tanggal_lahir', 
        'password_hash', 'qr_token', 'poin_disiplin', 'poin_keaktifan'
    ];
}