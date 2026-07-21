<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_desa' => ['required', 'string', 'max:255'],
            'alamat_desa' => ['required', 'string', 'max:255'],
            'operator_whatsapp' => ['required', 'string', 'max:30'],
            'email_desa' => ['required', 'email', 'max:255'],
            'deskripsi_situs' => ['nullable', 'string'],
            'wa_template_pesan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
