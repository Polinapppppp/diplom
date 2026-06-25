<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutExercise extends Model
{
protected $guarded=[];

public function workout()
    {
        return $this->belongsTo(Workout::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function getTargetValueAttribute()
    {
        return $this->exercise->type === 'time' ? $this->target_time : $this->target_reps;
    }
}
