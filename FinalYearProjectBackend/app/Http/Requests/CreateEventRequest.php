<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateEventRequest extends FormRequest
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
        // Define the validation rules for the fields that are set when a user attempts to create an event
        return [
            //
        ];
    }

    /**
     * Define the error messages for if validation rules are not met
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array of custom error messages
        $messages = [];

        // Return the error messages
        return $messages;
    }
}
