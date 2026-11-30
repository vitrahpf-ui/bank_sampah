<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class KalkulatorController extends Controller
{
    public function index() 
    {
        $jenisSampahs = JenisSampah::where('aktif', true)
        ->orderBy('nama')
        ->get();

        return view('nasabah.kalkulator', compact('jenisSampahs'));
    }

    
}
