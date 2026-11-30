<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    // READ: Menampilkan data nasabah dan petugas
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'nasabah');

        if (!in_array($tab, ['nasabah', 'petugas'])) {
            $tab = 'nasabah';
        }

        $q = $request->query('q');

        $users = User::where('role', $tab)
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('no_hp', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact(
            'users', 'tab', 'q'
        ));
    }

    public function create()
    {
    return view('admin.pengguna.create'); // sesuaikan dengan lokasi file Blade kamu
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'hp'       => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'      => $validated['nama'],
            'email'     => $validated['email'],
            'no_hp'     => $validated['hp'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'petugas',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.pengguna', ['tab' => 'petugas'])
            ->with('status', 'Akun petugas berhasil ditambahkan.');
    }
    public function toggle(User $user)
{
    $user->is_active = ! $user->is_active;
    $user->save();

    return back()->with('status', 'Status akun berhasil diperbarui.');
}

}
