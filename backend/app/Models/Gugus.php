<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Gugus extends Model
{
    use HasUuids;

    protected $table = 'gugus'; // <--- Ini yang mencegah jadi 'guguses'
    protected $fillable = ['nama_gugus', 'pendamping_id'];
}