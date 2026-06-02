<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteVideoJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'output_video_path' => ['required', 'string'],
            'metadata' => ['nullable', 'array'],
        ];
    }
}

