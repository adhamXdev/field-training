<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroDashboardTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'title',
        'live',
        'task_rate_label',
        'active_users_label',
        'saved_label',
        'integration',
        'slack',
        'output_label',
    ];
}
