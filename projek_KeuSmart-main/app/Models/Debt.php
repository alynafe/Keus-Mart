<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'jenis', 'nama_orang', 'jumlah', 'jatuh_tempo', 'keterangan', 'status_lunas'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
