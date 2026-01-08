<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class UserPasswordController extends Controller
{
    public function resetPasswordIndex(Request $request)
    {
        $users = User::when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%")
              ->orWhere('email', 'like', "%{$request->search}%");
        })->paginate(10);

        $pendingCount = \App\Models\PasswordResetRequest::where('status', 'pending')->count();

        return view('users.reset-password', compact('users', 'pendingCount'));
    }

    public function resetPassword(Request $request, User $user)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $newPassword = $request->password;

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($newPassword),
            'password_updated_at' => now(),
        ]);
        
        // Also resolving pending requests if any (keeping this useful logic)
        $pendingRequest = PasswordResetRequest::where('user_id', $user->id)
                            ->where('status', 'pending')
                            ->first();
        if ($pendingRequest) {
            $pendingRequest->status = 'resolved';
            $pendingRequest->save();
        }

        return redirect()
            ->route('users.reset-password')
            ->with('success', 'Password user berhasil direset.');
    }
}
