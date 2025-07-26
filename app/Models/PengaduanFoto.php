<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengaduanFoto extends Model
{
    use HasFactory;
    protected $table = 'pengaduan_foto';
    // protected $fillable = [
    //     'id_pengaduan',
    //     'foto',
    //     'keterangan',
    // ];

    protected $guarded = [];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan');
    }

    protected static function booted()
    {
        // Hapus foto lama saat update
        static::updating(function ($pengaduan_foto) {
            if ($pengaduan_foto->isDirty('foto') && $pengaduan_foto->getOriginal('foto')) {
                Storage::disk('public')->delete($pengaduan_foto->getOriginal('foto'));
            }
        });

        // Hapus foto saat data karyawan dihapus
        static::deleting(function ($pengaduan_foto) {
            if ($pengaduan_foto->foto) {
                Storage::disk('public')->delete($pengaduan_foto->foto);
            }
        });
    }

    // app/Models/PengaduanFoto.php
    public function getBase64Attribute()
    {
        $filePath = $this->foto; // contoh: 'pengaduan_fotos/namafile.jpg'

        if ($filePath && Storage::disk('public')->exists($filePath)) {
            $type = pathinfo($filePath, PATHINFO_EXTENSION);
            $data = Storage::disk('public')->get($filePath);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return null;
    }
}
