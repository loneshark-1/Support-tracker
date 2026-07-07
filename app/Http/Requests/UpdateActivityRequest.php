<?php

namespace App\Http\Requests;

use App\Models\ActivityLog;
use Illuminate\Foundation\Http\FormRequest;

class UpdateActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'activity_id' => ['required', 'exists:activity_definitions,id'],
            'status' => ['required', 'in:' . ActivityLog::STATUS_PENDING . ',' . ActivityLog::STATUS_DONE],
            'remark' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
