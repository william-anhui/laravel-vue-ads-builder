<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AdCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'headline' => ['required', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:1000'],
            'cta_text' => ['nullable', 'string', 'max:40'],
            'cta_url' => ['nullable', 'url', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
        ];
    }
}