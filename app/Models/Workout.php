<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workout extends Model
{
    protected $guarded = [];
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'workout_exercises')
            ->withPivot('id', 'sort_order', 'target_reps', 'target_time', 'rest_time_sec')
            ->orderBy('pivot_sort_order')
            ->withTimestamps();
    }

    public function workoutExercises()
    {
        return $this->hasMany(WorkoutExercise::class);
    }

    public function trainingLogs()
    {
        return $this->hasMany(TrainingLog::class);
    }

    public function getOrderedExercisesAttribute()
    {
        return $this->exercises()->orderBy('pivot_sort_order')->get();
    }
}
