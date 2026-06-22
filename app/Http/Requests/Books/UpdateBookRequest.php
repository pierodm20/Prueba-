<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        // TODO: Adjust authorization if the challenge needs it.
        return true;
    }

    public function rules(): array
    {
        // TODO: Define update-book validation rules.
        return [];
    }
}