<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    // Kolom-kolom yang dapat diisi (mass assignment)
    protected $fillable = [
        'id_karyawan',
        'no_pengaduan',
        'tgl_pengaduan',
        'judul',
        'deskripsi',
        'lokasi',
        'id_jns_pengaduan',
        'status',
    ];

    /**
     * Relasi ke model Karyawan
     */

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function relasifoto()
    {
        return $this->hasMany(PengaduanFoto::class, 'id_pengaduan');
    }

    public function jenis_pengaduan()
    {
        return $this->belongsTo(PengaduanJenis::class, 'id_jns_pengaduan');
    }

    // Hapus foto di pengaduan_foto
    protected static function booted()
    {
        static::deleting(function ($pengaduan) {
            foreach ($pengaduan->relasifoto as $foto) {
                if ($foto->foto && Storage::disk('public')->exists($foto->foto)) {
                    Storage::disk('public')->delete($foto->foto);
                }
                $foto->delete();
            }
        });
    }
}
