<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;

class SiteLinkRequest extends AdminFormRequest
{
    protected string $policyModel = SiteLink::class;

    protected string $routeParam = 'site_link';

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
