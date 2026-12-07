<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $task = $this->route('task');

        return ! ($task instanceof Task) || $this->user()->can('update', $task);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<In|string>>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Pending', 'In Progress', 'Completed'])],
            'priority' => ['required', Rule::in(['Low', 'Normal', 'High'])],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
        ];

        if ($this->route('task') instanceof Task) {
            $rules['tag_ids'] = ['sometimes', 'array'];
            $rules['tag_ids.*'] = ['bail', 'required', 'integer', 'distinct', 'exists:tags,id'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a task title.',
            'title.max' => 'The task title must be 255 characters or fewer.',
            'status.required' => 'Please select a task status.',
            'status.in' => 'Please select a valid task status.',
            'priority.required' => 'Please select a task priority.',
            'priority.in' => 'Please select a valid task priority.',
            'due_date.date_format' => 'Please enter a valid due date.',
        ];
    }
}
