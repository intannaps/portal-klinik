<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;

class SiteLinkController extends CrudController
{
    protected string $modelClass = SiteLink::class;

    protected string $routeName = 'admin.tautan';

    protected string $title = 'Tautan Sistem Informasi';

    protected array $searchColumns = ['label'];

    protected array $columns = [
        ['key' => 'label', 'label' => 'Label'],
        ['key' => 'url', 'label' => 'URL'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'label', 'label' => 'Label'],
        ['name' => 'url', 'label' => 'URL'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    public function store(SiteLinkRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(SiteLinkRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
