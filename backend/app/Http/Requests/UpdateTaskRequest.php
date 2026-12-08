<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->title)) {
            $this->merge([
                'title' => trim($this->title),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:150',
                'regex:/\S/',
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'priority' => [
                'sometimes',
                'in:low,medium,high',
            ],
            'due_date' => [
                'sometimes',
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
            'description.string' => 'La descripción debe ser un texto válido.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
            'due_date.date' => 'La fecha límite no es válida.',
            'status.in' => 'El estado seleccionado no es válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'priority' => 'prioridad',
            'due_date' => 'fecha límite',
            'status' => 'estado',
        ];
    }
}
