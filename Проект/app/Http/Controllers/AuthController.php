<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = trim($data['identifier']);
        $digits = preg_replace('/\D+/', '', $identifier);

        $query = User::query()
            ->where('login', $identifier)
            ->orWhere('email', $identifier);

        if ($digits !== '') {
            $query->orWhereRaw(
                "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '(', ''), ')', ''), '+', '') = ?",
                [$digits]
            );
        }

        $user = $query->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput()->withErrors([
                'identifier' => 'Неверный логин, телефон, email или пароль.',
            ]);
        }

        $request->session()->regenerate();
        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
