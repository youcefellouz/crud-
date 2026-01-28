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
    'borrow_date' => 'required|date|after_or_equal:today',
    'return_date' => 'nullable|date|after:borrow_date',
];
    }
    // في نفس الكلاس أو Controller:
          public function messages()
        {
    return [
        'borrow_date.after_or_equal' => 'La date d\'emprunt doit être aujourd\'hui ou dans le futur.',
        'return_date.after' => 'La date de retour doit être au moins un jour après la date d\'emprunt.',
          ];
             }
}
