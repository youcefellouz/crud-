<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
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
            'book_id' => 'sometimes|required|exists:books,id',
            'borrower_name' => 'sometimes|required|string|max:255',
            'borrow_date' => 'sometimes|required|date',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
            'status' => 'sometimes|required|string|in:ongoing,returned,overdue',
        ];
    }
}
