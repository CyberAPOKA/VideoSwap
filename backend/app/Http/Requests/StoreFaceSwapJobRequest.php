<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFaceSwapJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'video' => ['required', 'file', 'mimes:mp4,mov,webm', 'max:512000'],
            'face' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'replace_all_faces' => ['nullable', 'boolean'],
            'settings' => ['nullable', 'array'],
        ];
    }
}

