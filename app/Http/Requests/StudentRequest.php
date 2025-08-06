<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
            'email' => 'required|email|max:255|unique:students,email',
            'age' => 'required|integer|min:1|max:120',
            'class' => 'required|string|max:2',
            'year' => 'nullable|string|max:255',
            'created_at' => 'nullable|string|max:10',
            'updated_at' => 'nullable|date',



        ];
    }
}
