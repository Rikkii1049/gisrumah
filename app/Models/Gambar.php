<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gambar extends Model
{
    protected $table = 'tbl_gambar';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_resto',
        'nama',
    ];

    public function resto()
    {
        return $this->belongsTo(Resto::class, 'resto_id', 'id');
    }
}
