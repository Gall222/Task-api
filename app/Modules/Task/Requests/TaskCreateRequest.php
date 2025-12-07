<?php

declare(strict_types=1);

namespace App\Modules\Task\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,in_progress,done',
            'due_date' => 'nullable|date',
            'user_id' => 'required|exists:users,id',
            'attachment' => 'nullable|file|max:5120',
        ];
    }
}
