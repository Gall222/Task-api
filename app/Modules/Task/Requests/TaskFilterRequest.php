<?php

declare(strict_types=1);

namespace App\Modules\Task\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'nullable|string',
            'user_id' => 'nullable|integer',
            'due_date' => 'nullable|date',
        ];
    }
}
