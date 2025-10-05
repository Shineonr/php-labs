<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRubricRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:rubrics,name',
                'regex:/^[А-Яа-яЁёA-Za-z\s\-]+$/u', 
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Поле "Название рубрики" обязательно для заполнения.',
            'name.string' => 'Поле "Название рубрики" должно быть строкой.',
            'name.max' => 'Поле "Название рубрики" не должно превышать 100 символов.',
            'name.unique' => 'Такая рубрика уже существует.',
            'name.regex' => 'Поле "Название рубрики" должно содержать только буквы, пробелы или дефисы.',
        ];
    }
}
