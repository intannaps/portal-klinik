<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait AdminOnly
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, mixed $model): bool
    {
        return $actor->isAdmin();
    }

    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, mixed $model): bool
    {
        return $actor->isAdmin();
    }

    public function delete(User $actor, mixed $model): bool
    {
        return $actor->isAdmin();
    }
}
