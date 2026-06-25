<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingLogDetail extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function log()
    {
        return $this->belongsTo(TrainingLog::class, 'log_id');
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class, 'exercise_id');
    }
}

