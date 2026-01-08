<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Document;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true; // Semua user yang login bisa melihat daftar dokumen
    }

    public function view(User $user, Document $document)
    {
        // Allow Super Admin and Staff (authenticated users) to view documents
        // Logic: Checks if user has access. Currently usage implies all logged-in users can view.
        return true;
    }

    public function create(User $user)
    {
        // Hanya super admin yang bisa create
        return $user->isSuperAdmin();
    }

    public function update(User $user, Document $document)
    {
        // Hanya super admin yang bisa update
        return $user->isSuperAdmin();
    }

    public function delete(User $user, Document $document)
    {
        // Hanya super admin yang bisa delete
        return $user->isSuperAdmin();
    }
}