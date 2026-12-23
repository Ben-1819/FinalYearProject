<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateExperimentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow the user to continue
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Define the validation rules for updating an experiment
        return [
            //
        ];
    }

    /**
     * Create custom error messages for if validation rules are broken
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array containing error messages
        $messages = [];

        // Return the array of error messages
        return $messages;
    }
}
