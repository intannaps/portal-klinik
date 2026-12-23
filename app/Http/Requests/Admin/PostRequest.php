<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;

class PostRequest extends AdminFormRequest
{
    protected string $policyModel = Post::class;

    protected string $routeParam = 'post';

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRule('posts'),
            'type' => ['required', 'in:berita,pengumuman'],
            'category' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string'],
            'content_text' => ['nullable', 'string'],
            'image' => $this->imageRule(),
        ];
    }
}
