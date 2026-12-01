<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDrugRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'drug_id' => ['nullable', 'required_without:custom_drug_name'],
            'custom_drug_name' => ['nullable', 'required_without:drug_id', 'string', 'max:255'],
            'custom_drug_unite' => ['nullable', 'string', 'max:100'],
            'custom_drug_code' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'drug_id.required_without' => 'Veuillez sélectionner un médicament dans la liste ou saisir un nouveau nom.',
            'custom_drug_name.required_without' => 'Veuillez saisir le nom du médicament.',
        ];
    }

}
