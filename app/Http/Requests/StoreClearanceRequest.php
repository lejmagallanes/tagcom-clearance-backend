<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClearanceRequest extends FormRequest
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
            'datetime' => 'required|date',
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z\s,-]+$/'
            ],
            'age' => [
                'required',
                'integer',
                'min:0',
                'max:120',
            ],
            'sex' => [
                'required',
                'in:Male,Female',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0', // must be more than 0
                'regex:/^(?!0\d)\d+(\.\d{1,2})?$/' // prevent 012 or 00.50, allows 0.50, 10, 100.99
            ],
        ];
    }
}
