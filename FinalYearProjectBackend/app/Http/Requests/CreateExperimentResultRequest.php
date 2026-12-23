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
            'experiment_run_id' => ['required', 'integer', 'exists:experiment_runs,id'],
            'average_latency_ms' => ['required', 'integer'],
            'p95_latency_ms' => ['required', 'integer'],
            'total_requests' => ['required', 'integer'],
            'bytes_transferred' => ['required', 'integer'],
            'average_cpu_usage' => ['required', 'integer'],
            'peak_memory_mb' => ['required', 'integer'],
            'missed_updates' => ['required', 'integer'],
            'duplicate_updates' => ['required', 'integer']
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
        $messages = [
            'experiment_run_id.required' => 'Experiment Run ID is a required field',
            'experiment_run_id.integer' => 'Experiment Run ID must be an integer',
            'experiment_run_id.exists' => 'Experiment Run ID must be the ID of a record in the experiment runs table',
            'average_latency_ms.required' => 'Average Latency MS is a required field',
            'average_latency_ms.integer' => 'Average Latency MS must be an integer',
            'p95_latency_ms.required' => 'p95 Latency MS is a required field',
            'p95_latency_ms.integer' => 'p95 Latency MS must be an integer',
            'total_requests.required' => 'Total Requests is a required field',
            'total_requests.integer' => 'Total Requests must be an integer',
            'bytes_transferred.required' => 'Bytes Transferred is a required field',
            'bytes_transferred.integer' => 'Bytes Transferred must be an integer',
            'average_cpu_usage.required' => 'Average CPU Usage is a required field',
            'average_cpu_usage.integer' => 'Average CPU Usage must be an integer',
            'peak_memory_mb.required' => 'Peak Memory MB is a required field',
            'peak_memory_mb.integer' => 'Peak Memory MB must be an integer',
            'missed_updates.required' => 'Missed Updates is a required field',
            'missed_updates.integer' => 'Missed Updates must be an integer',
            'duplicate_updates.required' => 'Duplicate Updates is a required field',
            'duplicate_updates.integer' => 'Duplicate Updates must be an integer'
        ];

        // Return the error messages
        return $messages;
    }
}
