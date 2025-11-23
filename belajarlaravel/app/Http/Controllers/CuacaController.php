<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class CuacaController extends Controller
{
    public function index()
    {
        $kota = 'Banjarmasin';
        $apiKey = env('OPENWEATHER_API_KEY');

        $client = new Client();
        $response = $client->get("https://api.openweathermap.org/data/2.5/weather", [
            'query' => [
                'q' => $kota,
                'appid' => $apiKey,
                'units' => 'metric'
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return view('openweather.cuaca', ['cuaca' => $data]);
    }
}

