<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // WAJIB true
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string'
        ];
    }
}