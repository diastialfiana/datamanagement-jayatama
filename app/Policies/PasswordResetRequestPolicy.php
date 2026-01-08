<?php

namespace App\Policies;

use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PasswordResetRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PasswordResetRequest $passwordResetRequest): bool //|Response
    {
        if ($user->role !== 'admin' && $user->role !== 'super_admin') {
            return false;
        }

        // Admin cannot reset Super Admin
        if ($passwordResetRequest->user->role === 'super_admin' && $user->role !== 'super_admin') {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PasswordResetRequest $passwordResetRequest): bool
    {
        return $user->role === 'admin' || $user->role === 'super_admin';
    }
}
