<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kantor extends Model
{
    protected $fillable =
    [
        'id',
        'nama',
        'alamat',
        'kota',
        'no_telp',
        'nama_cp',
        'no_telp_cp',
        'is_active',
    ];


    use HasFactory;
    protected $table = 'kantor';

    // $table->string('nama', 255)->unique();
    //         $table->text('alamat')->nullable();
    //         $table->string('kota')->nullable();
    //         $table->string('no_telp')->nullable();
    //         $table->string('nama_cp')->nullable();
    //         $table->string('no_telp_cp')->nullable();
    //         $table->boolean('is_active')->default(true);


    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'id_kantor');
    }
}
