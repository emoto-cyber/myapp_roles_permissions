<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
             'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $this->route('student'),
            'age' => 'required|integer|min:1|max:120',
            'grade' => 'required|string|max:50',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:15',
            'enrollment_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',  
        ];
    }
}
