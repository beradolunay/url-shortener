<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;

class UserController extends Controller
{
    public function redirectgoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googlecallback()
    {
        try {
            $google_user = Socialite::driver('google')->user();
            $user = User::where('google_id', $google_user->getId())->first();

            if (!$user) {
                $u = User::where('email', $google_user->getEmail())->first();
                if (!$u) {
                    $new_user = User::create([
                        'name' => $google_user->getName(),
                        'email' => $google_user->getEmail(),
                        'google_id' => $google_user->getId(),
                    ]);
                    Auth::login($new_user, true);
                    return redirect()->route('home')->with('success', 'Hoş geldiniz! Hesabınız oluşturuldu.');
                } else {
                    $u->update(['google_id' => $google_user->getId()]);
                    Auth::login($u, true);
                    return redirect()->route('home')->with('success', 'Tekrar hoş geldiniz!');
                }
            } else {
                Auth::login($user, true);
                return redirect()->route('home')->with('success', 'Tekrar hoş geldiniz!');
            }
        } catch (\Throwable $th) {
            return redirect()->route('home')->with('error', 'Google ile giriş yapılırken bir hata oluştu.');
        }
    }

    public function login_validate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Tekrar hoş geldiniz!');
        }

        return redirect()->back()->with('error', 'E-posta veya şifre hatalı!');
    }

    public function register_validate(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|max:30',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user, true);

        return redirect()->route('home')->with('success', 'Hoş geldiniz! Hesabınız oluşturuldu.');
    }

    public function send_forgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('home')->with('success', 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.');
        }

        return redirect()->back()->with('error', 'Bu e-posta adresi ile kayıtlı bir hesap bulunamadı.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|max:30|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil bilgileriniz güncellendi.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Başarıyla çıkış yapıldı.');
    }
}
