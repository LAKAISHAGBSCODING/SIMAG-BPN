<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validateWithBag('masuk', [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data)) {
            return to_route('masuk')
                ->withErrors(['email' => 'Email atau kata sandi belum cocok.'], 'masuk')
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    public function register(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validateWithBag('daftar', [
            'name' => ['required', 'string', 'max:100'],
            'institution' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'password' => ['required', 'confirmed', 'max:72', Password::min(8)],
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return to_route('beranda');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('landing');
    }
}
