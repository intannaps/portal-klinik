<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;

class HeroSlideRequest extends AdminFormRequest
{
    protected string $policyModel = HeroSlide::class;

    protected string $routeParam = 'hero_slide';

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'primary_text' => ['nullable', 'string', 'max:255'],
            'primary_url' => ['nullable', 'string', 'max:255'],
            'secondary_text' => ['nullable', 'string', 'max:255'],
            'secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => $this->imageRule(),
        ];
    }
}
