<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string|max:255',
        ];
    }
}
