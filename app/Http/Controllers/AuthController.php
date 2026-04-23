<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function index()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function register_process(Request $request)
    {
        //try {
            $validated = $request->validate([
                'name'      => ['required'],
                'email'     => ['required', 'email', 'unique:users'],
                'password'  => ['required','confirmed']
            ],[
                'name.required' => 'Nama wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'password.required' => 'Password wajib diisi',
                'password.confirmed' => 'Konfirmasi password tidak cocok'
                ]);

        try {
            $response = $this->authService->register($validated);
            if (!$response) {
                return redirect()->back()->with('error', 'Registrasi gagal');
            }
            return redirect()->route('login')->with('success', 'Registrasi berhasil');
        } catch (\Throwable $th) {
            Log::error([
                'line'      => $th->getLine(),
                'file'      => $th->getFile(),
                'message'   => $th->getMessage()
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat registrasi');
        }
    }

        public function login(Request $request)

    {
        $validated = $request->validate([
            'email'     => ['required', 'email', 'exists:users'],
            'password'  => ['required']
        ],[
            'email.required'     => 'Email wajib diisi',
            'email.email'       => 'Email tidak valid',
            'email.exists'      => 'Email tidak terdaftar',
            'password.required' => 'Password wajib diisi'
        ]);

        try {
            $response = $this->authService->login($validated);

            if (!$response) {
                return redirect()->back()->with('error', 'Kredensial tidak valid');
            }
            return redirect('/panel.control')->with('success', 'Login berhasil');
        } catch (\Throwable $th) {
            Log::error('Auth controller login failed', [
                'line'      => $th->getLine(),
                'file'      => $th->getFile(),
                'message'   => $th->getMessage()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat login');
    }
}


}