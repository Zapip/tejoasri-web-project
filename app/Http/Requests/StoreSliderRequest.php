<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSliderRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'button_primary_label' => ['nullable', 'string', 'max:255'],
            'button_primary_url' => ['nullable', 'string', 'max:255'],
            'button_product_label' => ['nullable', 'string', 'max:255'],
            'button_secondary_label' => ['nullable', 'string', 'max:255'],
            'button_secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'in:true,false,on,off,1,0'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp,heic,heif', 'max:7168'],
        ];
    }
}
