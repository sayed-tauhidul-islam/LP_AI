<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Budget extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'budgets';

    protected $fillable = [
        'user_id',
        'category',
        'limit_amount',
        'period',       // daily | weekly | monthly | annual
        'alert_at',     // percentage (e.g. 80 = alert when 80% used)
        'color',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'limit_amount' => 'float',
        'alert_at'     => 'integer',
        'is_active'    => 'boolean',
    ];
}
