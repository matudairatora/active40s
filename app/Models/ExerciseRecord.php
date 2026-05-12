<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseRecord extends Model
{
    protected $fillable = [
        'user_id',
        'recorded_date',
        'exercise_name',
        'duration_minutes',
        'met_value',
        'calories_burned',
    ];

    protected $casts = [
        'recorded_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}