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

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser texto',
            'name.max' => 'El nombre no debe exceder los 255 caracteres',

            'description.required' => 'La descripción es obligatoria',
            'description.string' => 'La descripción debe ser texto',

            'price_per_day.required' => 'El precio por día es obligatorio',
            'price_per_day.numeric' => 'El precio debe ser un número',
            'price_per_day.min' => 'El precio no puede ser negativo',

            'resolution_height.required' => 'La altura de resolución es obligatoria',
            'resolution_height.integer' => 'La altura debe ser un número entero',
            'resolution_height.min' => 'La altura debe ser mayor a 0',

            'resolution_width.required' => 'El ancho de resolución es obligatorio',
            'resolution_width.integer' => 'El ancho debe ser un número entero',
            'resolution_width.min' => 'El ancho debe ser mayor a 0',

            'type.required' => 'El tipo es obligatorio',
            'type.in' => 'El tipo debe ser indoor o outdoor',

            'photo.file' => 'El archivo debe ser una imagen',
            'photo.max' => 'La imagen no debe pesar más de 5MB',
            'photo.mimes' => 'La imagen debe ser formato: jpg, jpeg, png o webp',
        ];
    }

}
