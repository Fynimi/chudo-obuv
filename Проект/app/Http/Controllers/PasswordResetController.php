<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
        ]);

        $identifier = trim($data['identifier']);

        $user = User::where('email', $identifier)
            ->orWhere('login', $identifier)
            ->first();

        if (! $user || ! $user->email) {
            return back()->withInput()->withErrors([
                'identifier' => 'Пользователь с таким email или логином не найден.',
            ]);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetLink = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        Log::info('Ссылка для восстановления пароля', [
            'email' => $user->email,
            'link' => $resetLink,
        ]);

        return back()
            ->with('success', 'Ссылка для восстановления пароля сформирована.')
            ->with('reset_link', $resetLink);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $row = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        $valid = $row
            && Hash::check($data['token'], $row->token)
            && Carbon::parse($row->created_at)->gt(now()->subHour());

        if (! $valid) {
            return back()->withInput()->withErrors([
                'token' => 'Ссылка недействительна или устарела. Запросите новую.',
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return back()->withInput()->withErrors(['email' => 'Пользователь не найден.']);
        }

        $user->update(['password' => $data['password']]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return redirect()->route('login')->with('success', 'Пароль восстановлен. Войдите с новым паролем.');
    }
}
