<?php

declare(strict_types=1);

namespace App\Modules\Task\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:planned,in_progress,done',
            'due_date' => 'sometimes|date',
            'user_id' => 'sometimes|exists:users,id',
            'attachment' => 'sometimes|file|max:5120',
        ];
    }
}
