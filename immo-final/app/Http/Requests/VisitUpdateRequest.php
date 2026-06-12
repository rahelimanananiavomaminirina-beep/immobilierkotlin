<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:confirmed,cancelled',
        ];
    }
}
