<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HealthProfile;
use App\Jobs\ProcessAISuggestion;

class HealthController extends Controller
{
    public function index()
    {
        $health = HealthProfile::where('user_id', Auth::id())->first();
        return view('health.index', compact('health'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age'                  => 'required|integer|min:13|max:120',
            'gender'               => 'required|in:male,female,other',
            'height_cm'            => 'required|numeric|min:50|max:300',
            'weight_kg'            => 'required|numeric|min:10|max:500',
            'activity_level'       => 'required|in:sedentary,light,moderate,active,very_active',
            'dietary_preferences'  => 'nullable|array',
            'allergies'            => 'nullable|array',
            'health_conditions'    => 'nullable|array',
            'health_goals'         => 'nullable|array',
            'daily_food_budget'    => 'required|numeric|min:0',
        ]);

        $validated['user_id']   = Auth::id();
        $validated['bmi']       = $this->calculateBMI($validated['weight_kg'], $validated['height_cm']);

        // Create temporary object to get calorie calculation
        $tempHealth = new HealthProfile($validated);
        $validated['daily_calorie_target'] = $tempHealth->calculateDailyCalories();

        HealthProfile::updateOrCreate(['user_id' => Auth::id()], $validated);

        // Update user profile_complete
        Auth::user()->update(['profile_complete' => true, 'age' => $validated['age'], 'gender' => $validated['gender']]);

        // Trigger AI update
        ProcessAISuggestion::dispatch(Auth::id())->delay(now()->addSeconds(2));

        return redirect()->route('dashboard')
            ->with('success', 'স্বাস্থ্য প্রোফাইল সংরক্ষিত! এআই ব্যক্তিগত পরামর্শ তৈরি করছে...');
    }

    public function update(Request $request)
    {
        return $this->store($request); // Same logic
    }

    public function getMealPlan()
    {
        $userId     = Auth::id();
        $suggestion = \App\Models\AISuggestion::where('user_id', $userId)
            ->whereNotNull('meal_plan')
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'success'   => (bool) $suggestion,
            'meal_plan' => $suggestion?->meal_plan ?? null,
        ]);
    }

    private function calculateBMI(float $weight, float $height): float
    {
        $heightM = $height / 100;
        return round($weight / ($heightM * $heightM), 1);
    }
}
