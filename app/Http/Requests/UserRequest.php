<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // <-- Importante añadir esto

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Detectamos si es una petición de actualización (PUT o PATCH)
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        // Obtenemos el usuario de la ruta ({user}) para ignorar su ID en el unique
        $userId = $this->route('user')?->id;

        return [
            'first_name' => [$isUpdate ? 'sometimes' : 'required', 'min:3', 'max:255'],
            'last_name'  => [$isUpdate ? 'sometimes' : 'required', 'min:3', 'max:255'],
            'dni'        => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::unique('users')->ignore($userId), // Ignora el DNI de este usuario
                'min:5',
                'max:255',
            ],
            'email'      => [
                $isUpdate ? 'sometimes' : 'required',
                'email',
                Rule::unique('users')->ignore($userId), // Ignora el email de este usuario
                'min:5',
                'max:255',
            ],
            'phone'      => [$isUpdate ? 'sometimes' : 'required', 'min:5', 'max:255'],
            'password'   => [$isUpdate ? 'sometimes' : 'required', 'nullable', 'min:8', 'max:15'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => "Has d'informar un nom",
            'last_name.required'  => "Has d'informar un llinatge",
            'dni.required'        => "Has d'informar un DNI",
            'email.required'      => "Has d'informar un email",
            'phone.required'      => "Has d'informar un telèfon",
            'dni.unique'          => "El DNI ja està registrat",
            'email.unique'        => "L'email ja està registrat",
            'password.required'   => "Has d'informar una contrasenya",
            'password.min'        => "La contrasenya ha de tenir com a mínim 8 caràcters",
            'password.max'        => "La contrasenya ha de tenir com a màxim 15 caràcters",
        ];
    }
}
