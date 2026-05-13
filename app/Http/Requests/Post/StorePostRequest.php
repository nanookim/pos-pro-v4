<?php
// app/Http/Requests/Post/StorePostRequest.php

namespace App\Http\Requests\Post;

use App\Enums\PostStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autorisasi via Policy di controller
    }

    public function rules(): array
    {
        return [
            'title'          => ['required', 'string', 'max:255'],
            'excerpt'        => ['nullable', 'string', 'max:500'],
            'content'        => ['required', 'string', 'min:100'],
            'status'         => ['required', new Enum(PostStatus::class)],
            'featured_image' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
            'tags'           => ['nullable', 'array'],
            'tags.*'         => ['integer', Rule::exists('tags', 'id')],
            'published_at'   => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.min' => 'Konten minimal 100 karakter.',
            'tags.*.exists' => 'Tag tidak valid.',
        ];
    }
}