<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;

class FacilityRequest extends AdminFormRequest
{
    protected string $policyModel = Facility::class;

    protected string $routeParam = 'facility';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'meta' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
