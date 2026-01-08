<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordResetRequest;

class PasswordResetRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check for existing pending request to avoid spam
        $existingRequest = PasswordResetRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('status', 'Permintaan reset password Anda sudah dikirim sebelumnya. Mohon tunggu konfirmasi admin.');
        }

        PasswordResetRequest::create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Permintaan reset password berhasil dikirim ke Admin. Silakan hubungi admin untuk proses selanjutnya.');
    }

    // Admin Actions
    public function update(Request $request, $id)
    {
        $resetRequest = PasswordResetRequest::findOrFail($id);
        
        // Use Policy
        $this->authorize('update', $resetRequest);

        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $user = $resetRequest->user;
        
        // Update User Password
        $user->password = bcrypt($request->password);
        $user->save();

        // Update Request Status
        $resetRequest->status = 'resolved';
        $resetRequest->save();

        return back()->with('success', 'Password berhasil direset untuk user: ' . $user->name);
    }

    public function destroy($id)
    {
        $resetRequest = PasswordResetRequest::findOrFail($id);
        
        // Use Policy
        $this->authorize('delete', $resetRequest);

        $resetRequest->status = 'ignored'; // Soft delete/ignore
        $resetRequest->save(); 

        return back()->with('success', 'Permintaan reset password diabaikan.');
    }
}
