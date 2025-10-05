<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStatyaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }


    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('statya', 'title')->where(function ($query) {
                    return $query->where('rubrics', $this->rubrics);
                }),
            ],
            'lid' => 'required|string|max:500',
            'content' => 'required|string',
            'rubrics' => [
                'required',
                'string',
                Rule::in($this->availableRubrics()), 
            ],
            'photo' => 'required|image|mimes:jpeg,png,jpg',
        ];
    }


    public function messages(): array
    {
        return [
            'title.required' => 'Поле "Заголовок" обязательно для заполнения.',
            'title.string' => 'Поле "Заголовок" должно быть строкой.',
            'title.max' => 'Поле "Заголовок" не должно превышать 255 символов.',

            'lid.required' => 'Поле "Лид" обязательно для заполнения.',
            'lid.string' => 'Поле "Лид" должно быть строкой.',
            'lid.max' => 'Поле "Лид" не должно превышать 500 символов.',

            'content.required' => 'Поле "Контент" обязательно для заполнения.',
            'content.string' => 'Поле "Контент" должно быть строкой.',

            'rubrics.required' => 'Необходимо выбрать рубрику.',
            'rubrics.string' => 'Поле "Рубрика" должно быть строкой.',
            'rubrics.in' => 'Выбранная рубрика недопустима.',

            'photo.required' => 'Необходимо загрузить изображение.',
            'photo.image' => 'Файл должен быть изображением.',
            'photo.mimes' => 'Файл должен быть в формате jpeg, png или jpg.',

            'title.unique' => 'В рубрике уже существует статья с таким заголовком.',

        ];
    }


    private function availableRubrics(): array
    {
        return \App\Models\Rubric::pluck('name')->toArray(); 
    }
}
