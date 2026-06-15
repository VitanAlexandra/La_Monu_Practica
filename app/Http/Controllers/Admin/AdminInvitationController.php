<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminInvitation as AdminInvitationMail;
use App\Models\AdminInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AdminInvitationController extends Controller
{
    public function index()
    {
        $admins = User::where('is_admin', true)->get();
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email',
        ]);

        // Prevent inviting an existing admin
        $existingAdmin = User::where('email', $data['email'])->where('is_admin', true)->first();
        if ($existingAdmin) {
            return back()->with('error', 'Acest utilizator este deja administrator.');
        }

        $token = Str::random(64);
        $invitation = AdminInvitation::create([
            'email' => $data['email'],
            'name' => $data['name'] ?? null,
            'token' => $token,
            'expires_at' => now()->addDays(7),
            'used' => false,
        ]);

        Mail::to($invitation->email)->send(new AdminInvitationMail($invitation));

        return redirect()->route('admin.admins.index')->with('success', 'Invitația a fost trimisă.');
    }

    public function accept(Request $request, $token)
    {
        $invitation = AdminInvitation::where('token', $token)
            ->where('used', false)
            ->where(function($q) { $q->whereNull('expires_at')->orWhere('expires_at', '>', now()); })
            ->first();

        if (! $invitation) {
            return redirect()->route('admin.login')->with('error', 'Linkul de invitație nu este valid sau a expirat.');
        }

        return view('admin.admins.accept', [
            'token' => $invitation->token,
            'email' => $invitation->email,
            'name' => $invitation->name,
        ]);
    }

    public function complete(Request $request, $token)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $invitation = AdminInvitation::where('token', $token)
            ->where('used', false)
            ->where(function($q) { $q->whereNull('expires_at')->orWhere('expires_at', '>', now()); })
            ->first();

        if (! $invitation || $invitation->email !== $request->email) {
            return redirect()->route('admin.login')->with('error', 'Datele invitației nu sunt valide.');
        }

        // Create or update user
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->is_admin = true;
            if ($invitation->name) {
                $user->name = $invitation->name;
            }
            $user->save();
        } else {
            $user = User::create([
                'name' => $invitation->name ?? $request->email,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_admin' => true,
            ]);
        }

        $invitation->used = true;
        $invitation->save();

        return redirect()->route('admin.login')->with('success', 'Contul a fost activat. Te poți autentifica.');
    }

    public function destroy(Request $request, User $user)
    {
        $adminsCount = User::where('is_admin', true)->count();
        if ($adminsCount <= 1) {
            return back()->with('error', 'Nu poți șterge ultimul administrator activ.');
        }

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Nu poți șterge contul tău în timp ce ești autentificat.');
        }

        $user->is_admin = false;
        $user->save();

        return back()->with('success', 'Administratorul a fost dezactivat.');
    }
}
