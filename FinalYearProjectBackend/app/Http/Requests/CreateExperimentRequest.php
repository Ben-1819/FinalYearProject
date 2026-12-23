<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateExperimentRequest extends FormRequest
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
        // Define the validation rules that apply when a user is creating an experiment
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['string', 'max: 255'],
            'client_count' => ['required', 'integer'],
            'update_interval_ms' => ['required', 'integer'],
            'polling_interval_ms' => ['required', 'integer'],
            'duration_seconds' => ['required', 'integer']
        ];
    }

    /**
     * Create custom error messages for if validation rules are not met
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array of error messages
        $messages = [
            'name.required' => 'Name is a required field',
            'name.string' => 'Name must be of data type string',
            'name.max' => 'Name must be 255 characters or less',
            'description.string' => 'Description must be of data type string',
            'description.max' => 'Description must be 255 characters or less',
            'client_count.required' => 'Client Count is a required field',
            'client_count.integer' => 'Client Count must be an integer',
            'update_interval_ms.required' => 'Update Interval MS is a required field',
            'update_interval_ms.integer' => 'Update Interval MS must be an integer',
            'polling_interval_ms.required' => 'Polling Interval MS is a required field',
            'polling_interval_ms.integer' => 'Polling Interval MS must be an integer',
            'duration_seconds.required' => 'Duration Seconds is a required field',
            'duration_seconds.integer' => 'Duration Seconds must be an integer'
        ];

        // Return the error messages
        return $messages;
    }
}
