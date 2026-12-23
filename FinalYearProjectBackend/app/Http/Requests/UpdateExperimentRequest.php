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
            'name' => ['string', 'max:255'],
            'description' => ['string', 'max:255'],
            'client_count' => ['integer'],
            'update_interval_ms' => ['integer'],
            'polling_interval_ms' => ['integer'],
            'duration_seconds' => ['integer']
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
        $messages = [
            'name.string' => 'Name must be a string',
            'name.max' => 'Name must be 255 characters or less',
            'description.string' => 'Description must be a string',
            'description.max' => 'Description must be 255 characters or less',
            'client_count.integer' => 'Client Count must be an integer',
            'update_interval_ms.integer' => 'Update Interval MS must be an integer',
            'polling_interval_ms.integer' => 'Polling Interval MS must be an integer',
            'duration_seconds.integer' => 'Duration Seconds must be an integer'
        ];

        // Return the array of error messages
        return $messages;
    }
}
