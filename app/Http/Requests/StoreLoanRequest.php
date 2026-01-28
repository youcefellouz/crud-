<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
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
    'book_id' => 'required|exists:books,id',
    'borrower_name' => 'required|string|max:255',
    'borrow_date' => 'required|date',
    'return_date' => 'nullable|date|after_or_equal:borrow_date',
];

    }
}
