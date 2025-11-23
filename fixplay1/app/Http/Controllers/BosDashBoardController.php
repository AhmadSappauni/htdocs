<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BosDashBoardController extends Controller
{
    public function index()
    {
        // Untuk sementara, isi dengan nilai dummy (0 atau angka uji coba)
        // Nanti kamu bisa ganti dengan query sesuai data aslimu.

        $todayPs = 0;
        $todayTotal = 0;
        $todayProd = 0;

        return view('bos.dashboard', compact('todayPs', 'todayTotal', 'todayProd'));
    }
}
