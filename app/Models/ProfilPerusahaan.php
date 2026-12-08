<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_perusahaan',
        'deskripsi',
        'sejarah',
        'visi',
        'misi',
        'alamat',
        'jam_operasional',
        'telepon',
        'email',
        'foto',
    ];
}
