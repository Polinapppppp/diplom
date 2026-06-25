<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    protected $guarded = [];
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function trainingLogs()
    {
        return $this->hasMany(TrainingLog::class);
    }

    public function achievements()
{
    return $this->belongsToMany(Achievement::class, 'user_achievements')
        ->withPivot('unlocked_at')
        ->withTimestamps()
        ->withTrashed();
}

    public function userAchievements()
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function activeTrainingLog()
    {
        return $this->hasOne(TrainingLog::class)
            ->whereIn('status', ['in_progress', 'draft'])
            ->latest();
    }
}
