<?php

namespace App\Http\Controllers;

use App\Models\MealRecord;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealRecordController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $meals = MealRecord::where('user_id', Auth::id())
            ->where('recorded_date', $date)
            ->orderBy('meal_type')
            ->get()
            ->groupBy('meal_type');

        $foodItems = FoodItem::orderBy('category')->orderBy('name')->get();

        return view('meals.index', compact('meals', 'foodItems', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recorded_date' => 'required|date',
            'meal_type'     => 'required|in:breakfast,lunch,dinner,snack',
            'food_item_id'  => 'nullable|exists:food_items,id',
            'food_name'     => 'required|string|max:100',
            'quantity'      => 'required|numeric|min:0.1|max:99',
            'calories'      => 'required|integer|min:0',
        ]);

        $validated['user_id'] = Auth::id();

        MealRecord::create($validated);

        return redirect()->route('meals.index', ['date' => $validated['recorded_date']])
            ->with('success', '食事を記録しました。');
    }

    public function destroy(MealRecord $mealRecord)
    {
        abort_if($mealRecord->user_id !== Auth::id(), 403);
        $date = $mealRecord->recorded_date;
        $mealRecord->delete();

        return redirect()->route('meals.index', ['date' => $date])
            ->with('success', '削除しました。');
    }
}