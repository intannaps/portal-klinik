<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends AdminFormRequest
{
    protected string $policyModel = StudyProgram::class;

    protected string $routeParam = 'study_program';

    public function rules(): array
    {
        $current = $this->route('study_program');
        $id = $current instanceof StudyProgram ? $current->getKey() : $current;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRule('study_programs'),
            'short_name' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:255', Rule::unique('study_programs', 'code')->ignore($id)],
            'description' => ['nullable', 'string'],
            'competencies_text' => ['nullable', 'string'],
            'careers_text' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
