<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $animalId = $this->route('animal')?->id;

        return [
            'enclosure_id' => ['required', 'integer', 'exists:enclosures,id'],
            'nickname' => ['required', 'string', 'min:4', 'max:151',
                Rule::unique('animals')->where('enclosure_id', $this->input('enclosure_id'))
                    ->ignore($animalId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'species' => ['required', 'string', 'min:2', 'max:80'],
            'birth_year' => ['required', 'integer', 'digits:4', 'between:1950,' . date('Y')],
            'daily_food_kg' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'is_endangered' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'numeric' => 'Поле «:attribute» должно быть числом.',
            'exists' => 'Выбранное значение поля «:attribute» не существует.',
            'nickname.min' => 'Кличка — не менее :min символов.',
            'nickname.max' => 'Кличка — не более :max символов.',
            'nickname.unique' => 'В этом вольере уже есть животное с такой кличкой.',
            'species.min' => 'Вид — не менее :min символов.',
            'species.max' => 'Вид — не более :max символов.',
            'description.max' => 'Описание — не более :max символов.',
            'digits' => 'Поле «:attribute» должно состоять из :digits цифр.',
            'between' => 'Поле «:attribute» — от :min до :max.',
            'daily_food_kg.min' => 'Корм — не меньше :min кг.',
            'daily_food_kg.max' => 'Корм — не больше :max кг.',
        ];
    }

    public function attributes(): array
    {
        return [
            'enclosure_id' => 'Вольер',
            'nickname' => 'Кличка',
            'description' => 'Описание',
            'species' => 'Вид',
            'birth_year' => 'Год рождения',
            'daily_food_kg' => 'Корм в день',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_endangered' => $this->boolean('is_endangered')]);
    }
}
