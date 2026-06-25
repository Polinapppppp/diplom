<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMeasurement extends Model
{
    protected $guarded = [];
    protected $casts = [
        'recorded_at' => 'date',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'chest' => 'decimal:2',
        'waist' => 'decimal:2',
        'hips' => 'decimal:2',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
