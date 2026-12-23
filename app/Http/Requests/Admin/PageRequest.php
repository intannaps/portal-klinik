<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;

class PageRequest extends AdminFormRequest
{
    protected string $policyModel = Page::class;

    protected string $routeParam = 'page';

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRule('pages'),
            'content' => ['nullable', 'string'],
            'leader_name' => ['nullable', 'string', 'max:255'],
            'leader_title' => ['nullable', 'string', 'max:255'],
            'vision_title' => ['nullable', 'string', 'max:255'],
            'vision' => ['nullable', 'string'],
            'missions_text' => ['nullable', 'string'],
            'values_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
