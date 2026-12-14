<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikulers';
    protected $primaryKey = 'id_kegiatan';

    protected $fillable = [
        'gambar',
        'nama_kegiatan',
        'hari',
        'waktu',
        'pembina',
        'deskripsi',
    ];
}