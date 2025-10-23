<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExportRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
            'type' => 'nullable|in:indoor,outdoor',
            'perPage' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];
    }
}
