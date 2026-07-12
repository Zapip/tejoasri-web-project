<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:berita,event,kegiatan'],
            'content' => ['required', 'string'],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:7168'], // Max 7MB
        ];
    }
}
