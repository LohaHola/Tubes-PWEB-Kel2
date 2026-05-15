<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    public const ASIYAH_SLUG = 'asiyah-poultry';

    /** Tabel di migrasi bernama `umkm`, bukan plural default Eloquent. */
    protected $table = 'umkm';

    protected $fillable = [
        'slug',
        'nama',
        'tagline',
        'deskripsi',
        'visi',
        'misi',
        'layanan',
        'pencapaian',
        'alamat',
        'no_hp',
    ];
}
