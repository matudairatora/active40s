<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'gender',
        'age',
        'height',
        'weight',
        'goal_weight',
        'activity_level',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 基礎代謝（BMR）を計算
    public function calcBmr(): float
    {
        if ($this->gender === 'male') {
            return 10 * $this->weight + 6.25 * $this->height - 5 * $this->age + 5;
        } else {
            return 10 * $this->weight + 6.25 * $this->height - 5 * $this->age - 161;
        }
    }

    // TDEE（1日消費カロリー）を計算
    public function calcTdee(): float
    {
        $multipliers = [
            'sedentary' => 1.2,
            'light'     => 1.375,
            'moderate'  => 1.55,
            'active'    => 1.725,
        ];

        return $this->calcBmr() * $multipliers[$this->activity_level];
    }

    // 目標カロリーを計算
    public function calcTargetCalories(): float
    {
        $tdee = $this->calcTdee();

        if ($this->goal_weight < $this->weight) {
            return $tdee - 500;
        } elseif ($this->goal_weight > $this->weight) {
            return $tdee + 300;
        }

        return $tdee;
    }
}