<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaduanJenis extends Model
{
    use HasFactory;
    protected $fillable =
    [
        'nama'
    ];

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_jns_pengaduan');
    }
}
