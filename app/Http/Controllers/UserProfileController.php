<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function edit()
    {
        $profile = UserProfile::where('user_id', Auth::id())->first();
        return view('profile.calorie', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'gender'         => 'required|in:male,female',
            'age'            => 'required|integer|min:1|max:120',
            'height'         => 'required|numeric|min:50|max:300',
            'weight'         => 'required|numeric|min:20|max:300',
            'goal_weight'    => 'required|numeric|min:20|max:300',
            'activity_level' => 'required|in:sedentary,light,moderate,active',
        ]);

        UserProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('dashboard')->with('success', 'プロフィールを保存しました。');
    }
}