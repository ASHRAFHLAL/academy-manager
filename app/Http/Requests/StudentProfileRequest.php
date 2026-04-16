<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return false;
    }
   public function rules()
{
    return [
        'student_id' => 'required|exists:students,id',
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
    ];
}

}
