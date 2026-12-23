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
            'experiment_run_id' => ['required', 'integer', 'exists:experiment_runs,id'],
            'event_type' => ['required', 'string', 'max:255'],
            'payload' => ['required', 'array']
        ];
    }

    /**
     * Define the error messages for if validation rules are not met
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Create an array of custom error messages
        $messages = [
            'experiment_run_id.required' => 'Experiment Run ID is a required field',
            'experiment_run_id.integer' => 'Experiment Run ID must be an integer',
            'experiment_run_id.exists' => 'The integer entered for Experiment Run ID must be the ID of a record in the experiment runs table',
            'event_type.required' => 'Event Type is a required field',
            'event_type.string' => 'Event Type must be an string',
            'event_type.max' => 'Event type must be 255 characters or less',
            'payload.required' => 'Payload is a required field',
            'payload.json' => 'Payload must be an array'
        ];

        // Return the error messages
        return $messages;
    }
}
