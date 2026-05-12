<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealRecord extends Model
{
    protected $fillable = [
        'user_id',
        'recorded_date',
        'meal_type',
        'food_item_id',
        'food_name',
        'quantity',
        'calories',
    ];

    protected $casts = [
        'recorded_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class);
    }

    // 食事区分の日本語変換
    public static function mealTypeLabel(string $type): string
    {
        return match($type) {
            'breakfast' => '朝食',
            'lunch'     => '昼食',
            'dinner'    => '夕食',
            'snack'     => '間食',
            default     => $type,
        };
    }
}