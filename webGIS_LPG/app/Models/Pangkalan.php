<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pangkalan extends Model
{
    protected $fillable = [
        'nama_pangkalan','alamat','kecamatan','latitude','longitude','stok_lpg'
    ];
}
