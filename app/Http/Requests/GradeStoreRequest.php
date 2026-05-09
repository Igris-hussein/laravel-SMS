<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GradeStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'student')],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'assignment_name' => ['required', 'string', 'max:255'],
            'score' => ['required', 'integer', 'min:0'],
            'max_score' => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $max = (int) $this->input('max_score', 0);
            $score = (int) $this->input('score', 0);
            if ($score > $max) {
                $validator->errors()->add('score', 'The score cannot be greater than max score.');
            }
        });
    }
}
