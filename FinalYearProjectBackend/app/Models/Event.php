<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        "id",
        "experiment_run_id",
        "event_type",
        "created_at",
        "updated_at"
    ];

    // Make sure precision is kept with dates
    protected $dateFormat = 'Y-m-d H:i:s.u';

    /**
     * Use casts to allow Laravel to automatically convert PHP arrays into JSON
     * when storing data and convert JSON into PHP when retrieving
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    /**
     * Define the relationship between the Event and UpdateDelivery models
     */
    public function updateDeliveries()
    {
        return $this->hasMany(UpdateDelivery::class);
    }

    /**
     * Define the relationship between the Event and ExperimentRun models
     */
    public function experimentRun()
    {
        return $this->belongsTo(ExperimentRun::class);
    }
}
