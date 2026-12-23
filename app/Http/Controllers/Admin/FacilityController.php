<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;

class FacilityController extends CrudController
{
    protected string $modelClass = Facility::class;

    protected string $routeName = 'admin.fasilitas';

    protected string $title = 'Fasilitas';

    protected array $searchColumns = ['name'];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'meta', 'label' => 'Meta'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Fasilitas'],
        ['name' => 'meta', 'label' => 'Meta'],
        ['name' => 'icon', 'label' => 'Ikon (Material Symbols)'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    public function store(FacilityRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(FacilityRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
