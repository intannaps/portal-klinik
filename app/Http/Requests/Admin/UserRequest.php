<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends AdminFormRequest
{
    protected string $policyModel = User::class;

    protected string $routeParam = 'user';

    public function rules(): array
    {
        $current = $this->route('user');
        $id = $current instanceof User ? $current->getKey() : $current;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'role' => ['required', 'in:admin,editor'],
            'password' => [$this->isMethod('post') ? 'required' : 'nullable', Password::min(8)],
        ];
    }
}
