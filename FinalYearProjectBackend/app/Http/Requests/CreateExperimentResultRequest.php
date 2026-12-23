<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateExperimentResultRequest extends FormRequest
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
        // Set the validation rules for whenever an experiment result is being created
        return [
            //
        ];
    }

    /**
     * Create custom error messages for if validation rules are not met
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array containing the error messages
        $messages = [];

        // Return the error messages
        return $messages;
    }
}
