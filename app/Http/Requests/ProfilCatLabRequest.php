<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfilCatLabRequest extends FormRequest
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
        return [
            'installation_id' => 'required|exists:installations,id',
            'systeme_angiographie' => 'required|string|max:255',
            'radioprotection' => 'required|string|max:255',
            'injecteur' => 'required|string|max:255',
            'moniteurs' => 'required|string|max:255',
            'controle_acces' => 'boolean',
            'table_patient' => 'required|string|max:255',
        ];
    }
}
