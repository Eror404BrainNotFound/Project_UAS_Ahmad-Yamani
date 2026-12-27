<?php

namespace App\Policies;

use App\Models\User;

class PostPolicy extends AdminOnlyPolicy
{
    /**
     * Berita dan pengumuman dapat dikelola admin maupun editor.
     */
    protected function boleh(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
