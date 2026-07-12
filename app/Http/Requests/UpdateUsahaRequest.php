<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUsahaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_usaha' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:bumdes,umkm'],
            'deskripsi' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kontak_wa' => ['required', 'string', 'max:30'],
            'pengelola' => ['required', 'string', 'max:255'],
            'map_url' => ['nullable', 'string', 'url', 'max:2000'],
            'toko_online_url' => ['nullable', 'string', 'url', 'max:2000'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:7168'], // Max 7MB
        ];
    }
}
