<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Report extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'reports';

    protected $fillable = [
        'user_id',
        'period_type',      // monthly | annual
        'period_label',     // "2025-01" or "2025"
        'total_income',
        'total_expenses',
        'total_savings',
        'net_balance',
        'savings_rate',
        'top_expense_categories',
        'daily_average_spend',
        'budget_adherence',
        'fin_score_avg',
        'forecast_next_month',
        'generated_at',
    ];

    protected $casts = [
        'total_income'             => 'float',
        'total_expenses'           => 'float',
        'total_savings'            => 'float',
        'net_balance'              => 'float',
        'savings_rate'             => 'float',
        'top_expense_categories'   => 'array',
        'daily_average_spend'      => 'float',
        'budget_adherence'         => 'float',
        'fin_score_avg'            => 'integer',
        'forecast_next_month'      => 'array',
        'generated_at'             => 'datetime',
    ];
}
