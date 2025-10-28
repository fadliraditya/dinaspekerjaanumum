<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    
    protected $fillable = [
        'nik',
        'nama',
        'jabatan',
        'divisi',
        'alamat',
        'telepon',
        'email',
        'tanggal_lahir',
        'jenis_kelamin'
    ];
    
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}
