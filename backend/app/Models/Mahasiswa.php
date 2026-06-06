<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasUuids;

    protected $table = 'mahasiswa'; // <--- Ini yang mencegah jadi 'mahasiswas'
    protected $fillable = [
        'nim', 'nama_lengkap', 'gugus_id', 'tanggal_lahir', 
        'password_hash', 'qr_token', 'poin_disiplin', 'poin_keaktifan', 'poin_penugasan'
    ];

    protected function totalKeseluruhan(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->poin_disiplin + $this->poin_keaktifan + $this->poin_penugasan,
        );
    }
}