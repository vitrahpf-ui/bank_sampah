<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(Request $request) 
    {
        $user = $request->user();
        return view('profile.index', compact('user'));
    }

    public function edit(Request $request){
        $user = $request->user();
        return view('profile.edit', compact('user'));
    }
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'

        ]);

        if($request->hasFile('foto')) {
            if($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
             $user->foto = $request->file('foto')->store('avatars', 'public');
        }  
        
        $user->name = $data['name'];
        $user->no_hp = $data['no_hp'];
        $user->alamat = $data['alamat'];
        $user->save();

        return redirect()->route('profile.index')
            ->with('success', 'Profil anda berhasil diperbarui');
       

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile.index')
        ->with('success', 'Kata sandi berhasil diubah');
    }


}
