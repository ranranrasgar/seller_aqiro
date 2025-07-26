<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penggajian extends Model
{
    use HasFactory;
    protected $table = 'penggajian';
    protected $fillable = [
        'id_karyawan',
        'periode',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'total_gaji',
        'file_pdf',
        'keterangan',
    ];
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }
}
