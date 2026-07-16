<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lapangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lapangan',
        'harga_per_jam',
        'foto_lapangan',
    ];

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}