<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
protected $guarded=[];

 public function workouts()
    {
        return $this->belongsToMany(Workout::class, 'workout_exercises')
                    ->withPivot('id', 'sort_order', 'sets', 'target_reps', 'target_time', 'rest_time_sec')
                    ->withTimestamps();
    }

    public function workoutExercises()
    {
        return $this->hasMany(WorkoutExercise::class);
    }

    public function trainingLogDetails()
    {
        return $this->hasMany(TrainingLogDetail::class);
    }

    public function isTimeBased()
    {
        return $this->type === 'time';
    }

    public function isRepsBased()
    {
        return $this->type === 'reps';
    }
    public function getMuscleGroupRuAttribute()
    {
        return self::getMuscleGroups()[$this->muscle_group] ?? $this->muscle_group;
    }


    public function getEquipmentRuAttribute()
    {
        return self::getEquipmentList()[$this->equipment] ?? $this->equipment;
    }

    public function getDifficultyRuAttribute()
    {
        return [
            'beginner' => 'Новичок',
            'intermediate' => 'Средний',
            'advanced' => 'Продвинутый',
        ][$this->difficulty] ?? $this->difficulty;
    }

    public function getTypeRuAttribute()
    {
        return [
            'reps' => 'Повторения',
            'time' => 'Время',
        ][$this->type] ?? $this->type;
    }

    public static function getMuscleGroups()
    {
        return [
            'chest' => 'Грудь',
            'back' => 'Спина',
            'legs' => 'Ноги',
            'shoulders' => 'Плечи',
            'arms' => 'Руки',
            'core' => 'Пресс',
            'cardio' => 'Кардио',
            'full_body' => 'Всё тело',
        ];
    }

    public static function getEquipmentList()
    {
        return [
            'bodyweight' => 'Собственный вес',
            'dumbbell' => 'Гантели',
            'barbell' => 'Штанга',
            'machine' => 'Тренажёр',
            'resistance_band' => 'Эспандер',
            'kettlebell' => 'Гиря',
            'none' => 'Без оборудования',
        ];
    }
}
