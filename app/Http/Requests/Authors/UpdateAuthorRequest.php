<?php

namespace App\Http\Requests\Authors;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        // TODO: Adjust authorization if the challenge needs it.
        return true;
    }

    public function rules(): array
    {
        // TODO: Define update-author validation rules.
        return [];
    }
}