<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;


class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $guarded = [];


    protected static function booted()
    {
        // Hapus foto lama saat update
        static::updating(function ($karyawan) {
            if ($karyawan->isDirty('foto') && $karyawan->getOriginal('foto')) {
                Storage::disk('public')->delete($karyawan->getOriginal('foto'));
            }
        });

        // Hapus foto saat data karyawan dihapus
        static::deleting(function ($karyawan) {
            if ($karyawan->foto) {
                Storage::disk('public')->delete($karyawan->foto);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_karyawan');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_karyawan');
    }

    public function kantor()
    {
        return $this->belongsTo(Kantor::class, 'id_kantor');
    }

    public function status_pernikahan()
    {
        return $this->belongsTo(StatusPernikahan::class, 'id_status_pernikahan');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'id_pendidikan');
    }

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'id_karyawan');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }
}
