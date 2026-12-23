<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class AdminFormRequest extends FormRequest
{
    /** @var class-string<Model> */
    protected string $policyModel;

    protected string $routeParam;

    public function authorize(): bool
    {
        $model = $this->route($this->routeParam);

        return $this->isMethod('post')
            ? $this->user()->can('create', $this->policyModel)
            : $this->user()->can('update', $model);
    }

    protected function slugRule(string $table): array
    {
        $current = $this->route($this->routeParam);
        $id = $current instanceof Model ? $current->getKey() : $current;

        return ['nullable', 'string', 'alpha_dash', 'max:255', Rule::unique($table, 'slug')->ignore($id)];
    }

    protected function imageRule(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }
}
