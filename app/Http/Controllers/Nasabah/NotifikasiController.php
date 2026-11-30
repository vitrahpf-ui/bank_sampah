<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $notifikasis = Notifikasi::where('role', 'nasabah')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $belumDibacaCount = Notifikasi::where('role', 'nasabah')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return view('notifikasi.index', compact('notifikasis', 'belumDibacaCount'));
    }

    public function buka($id)
    {
        $notif = Notifikasi::where('role', 'nasabah')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $notif->update(['is_read' => true]);

        return redirect($notif->url ?: route('nasabah.buku_tabungan'));
    }

    public function bacaSemua()
    {
        Notifikasi::where('role', 'nasabah')
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->route('nasabah.notifikasi.index');
    }
}