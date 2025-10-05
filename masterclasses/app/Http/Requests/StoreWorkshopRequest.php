<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkshopRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'master';
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'workshop_type_id' => ['required', 'exists:workshop_types,id'],
            'description' => ['required', 'string', 'max:1000'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'in:9-11,11-13,13-15,15-17'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Введите название мастер-класса.',
            'title.string' => 'Название мастер-класса должно быть строкой.',
            'title.max' => 'Название мастер-класса не должно превышать 255 символов.',

            'workshop_type_id.required' => 'Выберите вид творчества.',
            'workshop_type_id.exists' => 'Выбранный вид творчества не существует.',

            'description.required' => 'Описание мастер-класса обязательно для заполнения.',
            'description.string' => 'Описание мастер-класса должно быть строкой.',
            'description.max' => 'Описание мастер-класса не должно превышать 1000 символов.',

            'date.required' => 'Укажите дату мастер-класса.',
            'date.date' => 'Дата должна быть корректной.',
            'date.after_or_equal' => 'Дата не может быть в прошлом.',

            'time_slot.required' => 'Выберите время мастер-класса.',
            'time_slot.in' => 'Выбранное время недопустимо.',

            'max_participants.required' => 'Укажите максимальное количество участников.',
            'max_participants.integer' => 'Количество участников должно быть числом.',
            'max_participants.min' => 'Минимальное количество участников — 1.',
            'max_participants.max' => 'Максимальное количество участников — 100.',

            'price.required' => 'Укажите стоимость мастер-класса.',
            'price.numeric' => 'Стоимость должна быть числом.',
            'price.min' => 'Стоимость не может быть отрицательной.',

            'image.image' => 'Файл должен быть изображением.',
        ];
    }
}
