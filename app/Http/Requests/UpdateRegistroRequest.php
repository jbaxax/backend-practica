<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateRegistroRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'input1' => 'required|string|max:255',
            'input2' => 'required|string|max:255',
            'provincia_id' => 'required|exists:provincias,id',
            'distrito_id' => [
                'required',
                'exists:distritos,id',
                function ($attribute, $value, $fail) {
                    $distrito = \App\Models\Distrito::find($value);
                    if ($distrito && $distrito->provincia_id != $this->provincia_id) {
                        $fail('El distrito seleccionado no pertenece a la provincia seleccionada.');
                    }
                },
            ],
            'region_id' => [
                'required',
                'exists:regiones,id',
                function ($attribute, $value, $fail) {
                    $region = \App\Models\Region::find($value);
                    if ($region && $region->distrito_id != $this->distrito_id) {
                        $fail('La región seleccionada no pertenece al distrito seleccionado.');
                    }
                },
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'input1.required' => 'El campo input1 es obligatorio.',
            'input1.string' => 'El campo input1 debe ser una cadena de texto.',
            'input1.max' => 'El campo input1 no puede tener más de 255 caracteres.',
            'input2.required' => 'El campo input2 es obligatorio.',
            'input2.string' => 'El campo input2 debe ser una cadena de texto.',
            'input2.max' => 'El campo input2 no puede tener más de 255 caracteres.',
            'provincia_id.required' => 'La provincia es obligatoria.',
            'provincia_id.exists' => 'La provincia seleccionada no existe.',
            'distrito_id.required' => 'El distrito es obligatorio.',
            'distrito_id.exists' => 'El distrito seleccionado no existe.',
            'region_id.required' => 'La región es obligatoria.',
            'region_id.exists' => 'La región seleccionada no existe.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $validator->errors()
        ], 422));
    }
}
