<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $testimonial = $this->route('testimonial');

        if ($user === null) {
            return false;
        }

        return $testimonial instanceof Testimonial
            ? $user->can('update', $testimonial)
            : $user->can('create', Testimonial::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quote' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'meta' => ['nullable', 'string', 'max:255'],
            'initials' => ['nullable', 'string', 'max:10'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
            'accent' => ['nullable', 'string', Rule::in(['primary', 'gold'])],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
