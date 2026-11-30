<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function redirectTo()
    {
        if (Auth::user()->role == 'admin') {
            return route('admin.dashboard');
        } elseif (Auth::user()->role == 'petugas') {
            return route('petugas.dashboard');
        } else {
            return route('nasabah.dashboard');
        }

        return '/login';
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Wajibkan is_active = 1 saat proses login.
     */
    protected function credentials(Request $request)
    {
        return [
            $this->username() => $request->{$this->username()},
            'password' => $request->password,
            'is_active' => 1,
        ];
    }

    /**
     * Jika gagal login karena akun dinonaktifkan, arahkan ke halaman Akses Dibatasi.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where($this->username(), $request->{$this->username()})->first();

        if ($user && ! $user->is_active) {
            return redirect()->route('akun.dinonaktifkan');
        }

        $pesanError = 'Email/username atau password salah. Silakan periksa kembali.';

        $request->session()->flash('error', $pesanError);

        throw ValidationException::withMessages([
            $this->username() => [$pesanError],
        ]);
    }
}