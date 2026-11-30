<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index() 
    {
        $notifikasis = Notifikasi::where('role', 'petugas')
        ->latest()
        ->get();

        $belumDibacaCount = Notifikasi::where('role', 'petugas')
        ->where('is_read', false)
        ->count();

        return view('notifikasi.index', compact('notifikasis', 'belumDibacaCount'));
         

    }

    public function buka($id) 
    {
        $notif = Notifikasi::where('role', 'petugas')->findOrFail($id);
        $notif->update(['is_read' => true]);
        return redirect($notif->url ?: route('petugas.penarikan.index'));
    }
    
    public function bacaSemua()
    {
        Notifikasi::where('role', 'petugas')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->route('petugas.notifikasi.index');
    }
}
