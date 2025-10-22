<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisplayRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH')
            ? $this->getUpdateRules()
            : $this->getCreateRules();
    }

    private function getBaseRules()
    {
        return [
            'photo' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp'],
        ];
    }


    private function getCreateRules()
    {
        return array_merge(
            $this->getBaseRules(),
            [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price_per_day' => 'required|numeric|min:0',
                'resolution_height' => 'required|integer|min:1',
                'resolution_width' => 'required|integer|min:1',
                'type' => 'required|in:indoor,outdoor',
            ]
        );
    }

    private function getUpdateRules()
    {
        return array_merge(
            $this->getBaseRules(),
            [
                'name' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'price_per_day' => 'sometimes|numeric|min:0',
                'resolution_height' => 'sometimes|integer|min:1',
                'resolution_width' => 'sometimes|integer|min:1',
                'type' => 'sometimes|in:indoor,outdoor',
            ]
        );
    }

}
