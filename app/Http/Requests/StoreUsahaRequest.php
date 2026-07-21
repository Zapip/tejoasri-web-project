<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUsahaRequest extends FormRequest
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
            'kategori' => ['required', 'string', \Illuminate\Validation\Rule::in(\App\Enums\KategoriUsaha::values())],
            'deskripsi' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'dusun' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Enums\Dusun::values())],
            'kontak_wa' => ['required', 'string', 'max:30'],
            'pengelola' => ['required', 'string', 'max:255'],
            'map_url' => ['nullable', 'string', 'url', 'max:2000'],
            'toko_online_url' => ['nullable', 'string', 'url', 'max:2000'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,heic,heif', 'max:7168'], // Max 7MB
        ];
    }
}
