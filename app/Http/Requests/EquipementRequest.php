<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EquipementRequest extends FormRequest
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
            'code' => 'required|string|max:255',
            'numero_equipement' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'marque' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'numero_serie' => 'required|string|max:255',
            'modalite_id' => 'required|integer',
            'client_id' => 'required|integer',
            'software' => 'required|string|max:255',
            'date_installation' => 'required|date',
            'date_debut_garantie' => 'required|date',
            'plan_prev' => 'required|integer',
            'garantie' => 'required|string|max:255',
        ];
    }
}
