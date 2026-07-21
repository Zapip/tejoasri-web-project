<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateSliderRequest extends StoreSliderRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,heic,heif', 'max:7168'];

        return $rules;
    }
}
