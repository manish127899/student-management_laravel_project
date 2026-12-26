<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'admission_number' => ['required', 'string', 'max:20',
                Rule::unique('students')->ignore($this->route('student'))],
            'name' => ['required', 'string', 'max:100'],
            'class' => ['required', Rule::in(Student::CLASSES)],
            'section' => ['required', Rule::in(Student::SECTIONS)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'guardian_name' => ['nullable', 'string', 'max:100'],
            'guardian_contact' => ['required', 'digits:10'],
            'status' => ['required', Rule::in(Student::STATUSES)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ];
    }
}