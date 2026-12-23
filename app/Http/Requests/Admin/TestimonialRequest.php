<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;

class TestimonialRequest extends AdminFormRequest
{
    protected string $policyModel = Testimonial::class;

    protected string $routeParam = 'testimonial';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
