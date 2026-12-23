<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class UserController extends CrudController
{
    protected string $modelClass = User::class;

    protected string $routeName = 'admin.pengguna';

    protected string $title = 'Pengguna';

    protected array $searchColumns = ['name', 'email'];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'email', 'label' => 'Email'],
        ['key' => 'role', 'label' => 'Role'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama'],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin', 'editor' => 'Editor']],
        ['name' => 'password', 'label' => 'Kata Sandi (kosongkan jika tidak diganti)', 'type' => 'password'],
    ];

    protected function prepareData(FormRequest $request, ?Model $model = null): array
    {
        $data = parent::prepareData($request, $model);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    public function store(UserRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(UserRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
