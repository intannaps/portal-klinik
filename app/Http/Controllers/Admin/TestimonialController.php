<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected string $modelClass = Testimonial::class;

    protected string $routeName = 'admin.testimoni';

    protected string $title = 'Testimoni';

    protected array $searchColumns = ['name', 'quote'];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'role', 'label' => 'Peran'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama'],
        ['name' => 'role', 'label' => 'Peran'],
        ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'textarea'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    public function store(TestimonialRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(TestimonialRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
