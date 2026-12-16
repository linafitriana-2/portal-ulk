<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $program = $this->route('program');

        if ($user === null) {
            return false;
        }

        return $program instanceof StudyProgram
            ? $user->can('update', $program)
            : $user->can('create', StudyProgram::class);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('slug')) && trim($this->input('slug')) !== '') {
            $this->merge(['slug' => Str::slug($this->input('slug'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $program = $this->route('program');
        $programId = $program instanceof StudyProgram ? $program->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'alpha_dash', 'max:255', Rule::unique('study_programs', 'slug')->ignore($programId)],
            'faculty' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', Rule::in(['D3', 'D4', 'S1', 'S2', 'S3'])],
            'accreditation' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
