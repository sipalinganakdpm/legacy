<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WhatsappController extends Controller
{
    public function index()
    {
        return view('whatsapp.index');
    }

    public function status()
    {
        $response = Http::get('http://localhost:3000/qr');

        return response()->json($response->json());
    }
}