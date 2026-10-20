<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDebtRequest extends FormRequest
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
            'account_id' => [
                'required',
                'integer',
                'exists:accounts,id',
            ],

            'type' => [
                'required',
                Rule::in(['borrowed', 'lent']),
            ],

            'person_name' => [
                'required',
                'string',
                'max:255',
            ],

            'principal_amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'additional_amount' => [
                'nullable',
                'numeric',
                'gte:0',
            ],

            'additional_type' => [
                'nullable',
                Rule::in(['interest', 'fee', 'other']),
            ],

            'borrowed_date' => [
                'required',
                'date',
            ],

            'due_date' => [
                'nullable',
                'date',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
