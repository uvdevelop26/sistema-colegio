<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InstitucioneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $institucione = $this->route('institucione');

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'string', 'max:20'],
            'correo' => ['nullable', 'string', 'email', 'max:100'],
            'encargado' => ['nullable', 'string', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('instituciones', 'slug')->ignore($institucione),
            ],
            'ciudade_id' => ['required', 'int']
        ];
    }
}
