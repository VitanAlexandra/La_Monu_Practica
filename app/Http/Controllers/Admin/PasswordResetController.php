<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        if (auth()->check() && auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $adminExists = User::where('email', $request->email)
            ->where('is_admin', true)
            ->exists();

        if ($adminExists) {
            try {
                $status = Password::sendResetLink($request->only('email'));
            } catch (\Throwable $e) {
                Log::error('Password reset email failed', [
                    'email' => $request->email,
                    'error' => $e->getMessage(),
                ]);

                return back()->with('error', 'Emailul de resetare nu a putut fi trimis momentan. Verificați configurarea emailului.');
            }

            if ($status !== Password::RESET_LINK_SENT) {
                Log::error('Password reset link not sent', [
                    'email' => $request->email,
                    'status' => $status,
                ]);

                return back()->with('error', 'Emailul de resetare nu a putut fi trimis momentan. Verificați configurarea emailului.');
            }
        }

        return back()->with('status', 'Dacă această adresă există în sistem, vei primi un email cu instrucțiuni de resetare.');
    }

    public function showResetForm(Request $request, $token = null)
    {
        if (auth()->check() && auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $adminUser = User::where('email', $request->email)
            ->where('is_admin', true)
            ->first();

        if (! $adminUser) {
            return back()->withErrors(['email' => 'Datele de resetare nu sunt valide.']);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('admin.login')
                ->with('success', 'Parola a fost resetată. Te poți autentifica acum.');
        }

        return back()->withErrors(['email' => 'Datele de resetare nu sunt valide.']);
    }
}
