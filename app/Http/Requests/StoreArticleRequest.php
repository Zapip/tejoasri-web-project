<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', \Illuminate\Validation\Rule::in(\App\Enums\ArticleCategory::values())],
            'content' => ['required', 'string'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', \Illuminate\Validation\Rule::in(\App\Enums\ArticleStatus::values())],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,heic,heif', 'max:7168'], // Max 7MB
        ];
    }
}
