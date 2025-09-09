<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class AuthController extends Controller
{
    // 🟢 Tampilkan Form Login
    public function showLogin()
    {
        return view('auth.login'); // pakai folder auth
    }

    // 🟢 Proses Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = DB::table('users')
            ->where('email', $credentials['email'])
            ->where('password', $credentials['password']) // TANPA HASH
            ->first();

        if ($user) {
            Auth::loginUsingId($user->id);
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // 🟢 Tampilkan Form Register
    public function showRegister()
    {
        return view('auth.register'); // pakai folder auth
    }

    // 🟢 Proses Register
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:3',
        ]);

        DB::table('users')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => $request->password, // TANPA HASH
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // 🟢 Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // 🟢 Download Data Users ke Excel
    public function downloadExcel()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
