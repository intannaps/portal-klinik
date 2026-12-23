<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin() || $actor->isEditor();
    }

    public function view(User $actor, Post $post): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return $this->viewAny($actor);
    }

    public function update(User $actor, Post $post): bool
    {
        return $this->viewAny($actor);
    }

    public function delete(User $actor, Post $post): bool
    {
        return $this->viewAny($actor);
    }
}
