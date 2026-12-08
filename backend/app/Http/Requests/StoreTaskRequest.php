<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:150',
                'regex:/\S/',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'priority' => [
                'sometimes',
                'in:low,medium,high',
            ],

            'due_date' => [
                'nullable',
                'date',
            ],

            'status' => [
                'sometimes',
                'in:pending,completed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'title.regex' => 'El título no puede contener únicamente espacios.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
            'status.in' => 'El estado seleccionado no es válido.',
        ];
    }
}
