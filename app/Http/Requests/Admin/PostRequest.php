<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $post = $this->route('post');

        if ($user === null) {
            return false;
        }

        return $post instanceof Post
            ? $user->can('update', $post)
            : $user->can('create', Post::class);
    }

    public function isAnnouncement(): bool
    {
        return $this->routeIs('admin.announcements.*');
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
        $post = $this->route('post');
        $postId = $post instanceof Post ? $post->id : null;
        $isAnnouncement = $this->isAnnouncement();

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'alpha_dash', 'max:255', Rule::unique('posts', 'slug')->ignore($postId)],
            'category' => $isAnnouncement
                ? ['nullable', 'string', 'max:255']
                : ['required', 'string', Rule::in(Post::CATEGORIES)],
            'badge' => $isAnnouncement
                ? ['nullable', 'string', 'max:255']
                : ['nullable', 'string', 'max:255'],
            'variant' => $isAnnouncement
                ? ['nullable', 'string', Rule::in(['gold', 'success', 'neutral'])]
                : ['nullable', 'string', 'max:20'],
            'author' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
