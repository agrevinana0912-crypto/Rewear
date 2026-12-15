<?php

namespace App\Http\Controllers;

use App\Models\UserRewear;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // HALAMAN REGISTER
    public function showRegister()
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'NAMA' => 'required|string|max:100',
            'EMAIL' => 'required|email|max:100|unique:user_rewear,EMAIL',
            'PASSWORD' => 'required|string|min:8|confirmed',
        ]);

        $user = UserRewear::create([
            'NAMA' => $request->NAMA,
            'EMAIL' => $request->EMAIL,
            'PASSWORD' => Hash::make($request->PASSWORD),
            'ROLE' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    // HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'EMAIL' => 'required|email',
            'PASSWORD' => 'required|string',
        ]);

        $user = UserRewear::where('EMAIL', $request->EMAIL)->first();

        if (!$user || !Hash::check($request->PASSWORD, $user->PASSWORD)) {
            return back()
                ->withErrors(['EMAIL' => 'Email atau password salah.'])
                ->onlyInput('EMAIL');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $role = strtolower(trim($user->ROLE));

        if ($role === 'user') {
            return redirect('/dashboard');
        }

        if ($role === 'seller') {
            return redirect('/products');
        }

        if ($role === 'admin') {
            return redirect('/kategori');
        }

        Auth::logout();

        return redirect('/login')
            ->withErrors(['EMAIL' => 'Role akun tidak dikenali.']);
    }

    // DASHBOARD USER
    public function dashboard()
    {
        $products = Product::where('stok', '>', 0)
            ->latest()
            ->get();

        return view('user.dashboard', compact('products'));
    }

    // HALAMAN EDIT PROFIL
    public function editProfile()
    {
        $user = Auth::user();

        return view('user.edit-akun', compact('user'));
    }

    // UPDATE PROFIL
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'NAMA' => 'required|string|max:100',

            'EMAIL' => [
                'required',
                'email',
                'max:100',
                Rule::unique('user_rewear', 'EMAIL')
                    ->ignore($user->ID_USER, 'ID_USER'),
            ],

            'NO_HP' => 'nullable|string|max:20',
            'ALAMAT' => 'nullable|string|max:255',
        ]);

        $user->NAMA = $request->NAMA;
        $user->EMAIL = $request->EMAIL;
        $user->NO_HP = $request->NO_HP;
        $user->ALAMAT = $request->ALAMAT;

        $user->save();

        return redirect()
            ->route('user.akun')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
