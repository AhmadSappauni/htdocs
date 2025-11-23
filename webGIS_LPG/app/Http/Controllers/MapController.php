<?php

namespace App\Http\Controllers;

use App\Models\Pangkalan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MapController extends Controller
{
    public function index()
    {
        return view('map'); // halaman peta
    }

    public function data()
    {
        // kirim hanya field yang diperlukan
        return Pangkalan::select('id','nama_pangkalan','alamat','latitude','longitude','stok_lpg')->get();
    }
}
