<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkshopRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'master';
    }

    public function rules()
    {
        return [
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'description.required' => 'Пожалуйста, введите описание.',
            'description.string' => 'Описание должно быть текстом.',
            'description.max' => 'Описание не должно превышать 1000 символов.',
            'price.required' => 'Пожалуйста, укажите цену.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
        ];
    }
}
