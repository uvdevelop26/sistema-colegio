<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('numero_documento') && is_string($this->numero_documento)) {
            $this->merge([
                'numero_documento' => str_replace('.', '', trim($this->numero_documento)),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // 1. Obtenemos el usuario actual desde la ruta
        // (Asegúrate de que el comodín en tu ruta sea {user}, ej: Route::put('/users/{user}', ...))
        $user = $this->route('user');

        // Obtenemos el ID de la persona asociada a este usuario para ignorarla en su tabla
        $personaId = $user ? $user->persona_id : null;
        $userId = $user ? $user->id : null;

        return [
            // Rol y datos generales
            'role' => ['required', 'exists:roles,id'],

            // TABLA PERSONAS
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'sexo' => ['required', Rule::in(['M', 'F'])],
            'tipo_documento' => ['required', 'string', 'max:20'],
            'numero_documento' => [
                'nullable',
                'string',
                'regex:/^[0-9]+$/',
                'max:20',
                //Rule::unique('personas', 'numero_documento')->ignore($personaId)
            ],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'correo' => [
                'nullable',
                'string',
                'email',
                'max:100',
            ],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudade_id' => ['required', 'integer', 'exists:ciudades,id'],
            // CAMPOS CONDICIONALES DE PERFILES 
            // administradores
            'fecha_contratacion_adm' => ['nullable', 'date'],
            'observacion_adm' => ['nullable', 'string', 'max:255'],
            //profesores
            'fecha_contratacion_prof' => ['nullable', 'date'],
            'formacion_academica' => [
                Rule::requiredIf(fn() => $this->role == 2 || $this->role == 'profesor'),
                'nullable',
                'string',
                'max:255'
            ],
            'especialidad' => [
                Rule::requiredIf(fn() => $this->role == 2 || $this->role == 'profesor'),
                'nullable',
                'string',
                'max:255'
            ],
            'observacion_prof' => ['nullable', 'string', 'max:255'],
            //padres    
            'parentesco' => [
                Rule::requiredIf(fn() => $this->role == 3 || $this->role == 'padre'),
                'nullable',
                'string',
                'max:100'
            ],
            'observacion_padre' => ['nullable', 'string', 'max:255'],
            //cajero
            'fecha_contratacion_caj' => ['nullable', 'date'],
            'turno' => [
                Rule::requiredIf(fn() => $this->role == 'cajero' || $this->role == 4),
                'nullable',
                'string',
                'max:50'
            ],
            'observacion_caj' => ['nullable', 'string', 'max:255'],
            // TABLA USERS 
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($userId)
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'slug')->ignore($userId)
            ],
            // La contraseña es opcional al actualizar (si viene vacía, no se exige)
            'password' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'string',
                'min:8',
                'max:100',
                'confirmed'
            ],
            'password_confirmation' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'string',
            ],
            'estado' => ['required', 'string', 'max:50', Rule::in(['activo', 'inactivo', 'suspendido'])]
        ];
    }

    public function messages(): array
    {
        return [
            'numero_documento.regex' => 'El número de documento solo debe contener dígitos sin puntos ni guiones.',
        ];
    }
}
