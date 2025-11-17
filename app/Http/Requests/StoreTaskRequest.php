<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['new', 'in_progress', 'done', 'archived'])],
            'priority' => ['required', 'integer', 'min:1', 'max:5'],
            'due_date' => ['nullable', 'date'],
            'karada_project' => ['required', Rule::in(['karada_u', 'prohuntr', 'other'])],
        ];
    }
}
