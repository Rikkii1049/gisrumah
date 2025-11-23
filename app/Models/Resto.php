<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resto extends Model
{
    protected $table = 'tbl_resto';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'deskripsi',
        'lat',
        'lon',
        'alamat',
        'halal',
        'jam_buka',
        'sahur',
        'no_telp',
        'dibuat_pada',
        'diupdate_pada',
    ];

    // Relationship to images
    public function gambar()
    {
        return $this->hasMany(Gambar::class, 'id_resto', 'id'); // one resto can have multiple images
    }
}
