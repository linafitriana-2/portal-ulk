<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $facility = $this->route('facility');

        if ($user === null) {
            return false;
        }

        return $facility instanceof Facility
            ? $user->can('update', $facility)
            : $user->can('create', Facility::class);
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
        $facility = $this->route('facility');
        $facilityId = $facility instanceof Facility ? $facility->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'alpha_dash', 'max:255', Rule::unique('facilities', 'slug')->ignore($facilityId)],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'summary' => ['required', 'string'],
            'features' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
