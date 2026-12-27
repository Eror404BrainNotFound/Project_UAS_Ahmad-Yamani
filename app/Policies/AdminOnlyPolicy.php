<?php

namespace App\Policies;

use App\Models\User;

abstract class AdminOnlyPolicy
{
    /**
     * Aturan dasar: hanya admin yang diizinkan. Policy khusus dapat menimpanya.
     */
    protected function boleh(User $user): bool
    {
        return $user->isAdmin();
    }

    public function viewAny(User $user): bool
    {
        return $this->boleh($user);
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $this->boleh($user);
    }

    public function create(User $user): bool
    {
        return $this->boleh($user);
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $this->boleh($user);
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $this->boleh($user);
    }
}
