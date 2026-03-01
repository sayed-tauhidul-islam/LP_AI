<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AISuggestion extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'ai_suggestions';

    protected $fillable = [
        'user_id',
        'type',               // financial | health | combined
        'prompt_snapshot',    // the prompt sent to AI (for research)
        'suggestion_data',    // JSON decoded AI response
        'fin_score',          // 0-100 FinScore
        'daily_limit',
        'monthly_savings_target',
        'meal_plan',          // AI generated meal plan
        'tips',               // array of tips
        'anomalies',          // detected anomalies
        'model_used',         // gpt-4o etc.
        'tokens_used',
        'generated_at',
    ];

    protected $casts = [
        'suggestion_data' => 'array',
        'meal_plan'       => 'array',
        'tips'            => 'array',
        'anomalies'       => 'array',
        'fin_score'       => 'integer',
        'daily_limit'     => 'float',
        'tokens_used'     => 'integer',
        'generated_at'    => 'datetime',
    ];
}
