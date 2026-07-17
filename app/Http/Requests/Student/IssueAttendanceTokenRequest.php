<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class IssueAttendanceTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() === true;
    }

    public function rules(): array
    {
        return [
            'attendance_session_id' => ['required', 'integer', 'exists:attendance_sessions,id'],
        ];
    }
}
