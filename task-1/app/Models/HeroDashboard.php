<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;

class HeroDashboard extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = [
        'title',
        'live',
        'task_rate_label',
        'active_users_label',
        'saved_label',
        'integration',
        'slack',
        'output_label',
    ];

    protected $fillable = [
        'chart_values',
        'task_rate',
        'active_users',
        'saved_hours',
        'task_rate_change',
        'active_users_change',
        'saved_hours_change',
        'output_percentage',
    ];

    protected $casts = [
        'chart_values' => 'array',
        'task_rate' => 'integer',
        'active_users' => 'float',
        'saved_hours' => 'integer',
        'task_rate_change' => 'integer',
        'active_users_change' => 'integer',
        'saved_hours_change' => 'integer',
        'output_percentage' => 'integer',
    ];
}
