<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class HealthProfile extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'health_profiles';

    protected $fillable = [
        'user_id',
        'age',
        'gender',
        'height_cm',
        'weight_kg',
        'bmi',
        'activity_level',       // sedentary | light | moderate | active | very_active
        'dietary_preferences',  // array: vegetarian, vegan, halal, gluten-free, etc.
        'allergies',            // array
        'health_conditions',    // array: diabetes, hypertension, etc.
        'health_goals',         // array: lose_weight, gain_muscle, maintain, etc.
        'daily_food_budget',
        'daily_calorie_target',
        'water_intake_target',  // liters
    ];

    protected $casts = [
        'height_cm'             => 'float',
        'weight_kg'             => 'float',
        'bmi'                   => 'float',
        'dietary_preferences'   => 'array',
        'allergies'             => 'array',
        'health_conditions'     => 'array',
        'health_goals'          => 'array',
        'daily_food_budget'     => 'float',
        'daily_calorie_target'  => 'integer',
        'water_intake_target'   => 'float',
    ];

    // Calculate BMI
    public function calculateBMI(): float
    {
        if ($this->height_cm && $this->weight_kg) {
            $heightM = $this->height_cm / 100;
            return round($this->weight_kg / ($heightM * $heightM), 1);
        }
        return 0;
    }

    public function getBMICategory(): string
    {
        $bmi = $this->bmi ?? $this->calculateBMI();
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25)   return 'Normal';
        if ($bmi < 30)   return 'Overweight';
        return 'Obese';
    }

    // Daily calorie needs using Mifflin-St Jeor equation
    public function calculateDailyCalories(): int
    {
        if (!$this->weight_kg || !$this->height_cm || !$this->age) return 2000;

        if ($this->gender === 'male') {
            $bmr = (10 * $this->weight_kg) + (6.25 * $this->height_cm) - (5 * $this->age) + 5;
        } else {
            $bmr = (10 * $this->weight_kg) + (6.25 * $this->height_cm) - (5 * $this->age) - 161;
        }

        $multiplier = match($this->activity_level) {
            'sedentary'   => 1.2,
            'light'       => 1.375,
            'moderate'    => 1.55,
            'active'      => 1.725,
            'very_active' => 1.9,
            default       => 1.55,
        };

        return (int) round($bmr * $multiplier);
    }
}
