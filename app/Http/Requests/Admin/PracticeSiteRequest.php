<?php

namespace App\Http\Requests\Admin;

use App\Models\PracticeSite;

class PracticeSiteRequest extends AdminFormRequest
{
    protected string $policyModel = PracticeSite::class;

    protected string $routeParam = 'practice_site';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRule('practice_sites'),
            'type' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'units_text' => ['nullable', 'string'],
            'quota' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', 'max:255'],
            'mou_until' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'study_program_ids' => ['required', 'array', 'min:1'],
            'study_program_ids.*' => ['integer', 'exists:study_programs,id'],
            'image' => $this->imageRule(),
        ];
    }
}
