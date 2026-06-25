<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TrainingLog extends Model
{
    protected $guarded = [];
     public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(
            Exercise::class, 
            'training_log_details', 
            'log_id',               
            'exercise_id'          
        )->withPivot(
            'id', 
            'exercise_order', 
            'is_completed', 
            'actual_value', 
            'sets_completed',
            'target_time',      
            'target_reps',     
            'rest_time_sec'     
        )
        ->orderBy('pivot_exercise_order');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }

    public function details()
    {
        return $this->hasMany(TrainingLogDetail::class, 'log_id');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['in_progress', 'draft']);
    }

    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('scheduled_date', $date);
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function getProgressPercentAttribute()
    {
        if (!$this->workout)
            return 0;

        $totalExercises = $this->workout->exercises()->count();
        if ($totalExercises === 0)
            return 0;

        $completedDetails = $this->details()->where('is_completed', true)->count();
        return round(($completedDetails / $totalExercises) * 100);
    }


}
