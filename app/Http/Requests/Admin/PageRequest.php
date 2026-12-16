<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $page = $this->route('page');

        if ($user === null) {
            return false;
        }

        return $page instanceof Page
            ? $user->can('update', $page)
            : $user->can('create', Page::class);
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
        $page = $this->route('page');
        $pageId = $page instanceof Page ? $page->id : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'alpha_dash', 'max:120', Rule::unique('pages', 'slug')->ignore($pageId)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'paragraphs' => ['nullable', 'string'],
            'facts' => ['nullable', 'string'],
            'stats' => ['nullable', 'string'],
            'greeting_title' => ['nullable', 'string', 'max:255'],
            'rector_name' => ['nullable', 'string', 'max:255'],
            'rector_role' => ['nullable', 'string', 'max:255'],
            'quote' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'missions' => ['nullable', 'string'],
        ];
    }
}
