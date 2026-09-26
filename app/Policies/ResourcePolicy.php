<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ResourcePolicy
{
    use HandlesAuthorization;

    /**
     * Librarian editor/admin boleh melihat semua konten, staf tidak.
     */
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function view(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function update(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function delete(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function restore(User $user): bool
    {
        return $user->canAccessAdmin();
    }

    public function forceDelete(User $user): bool
    {
        return $user->isAdmin();
    }
}
