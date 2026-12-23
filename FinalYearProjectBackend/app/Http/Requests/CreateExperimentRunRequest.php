<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateExperimentRunRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow the user to make the request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Define the validation rules for creating an experiment run
        return [
            //
        ];
    }

    /**
     * Define the error messages for if validation rules are broken
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array of error messages
        $messages = [];

        // Return the error messages
        return $messages;
    }
}
