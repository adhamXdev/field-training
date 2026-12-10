<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSectionTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'badge_before',
        'badge_rank',
        'badge_after',
        'title',
        'highlight',
        'description',
        'button_text',
        'demo_text',
        'trust_1',
        'trust_2',
        'trust_3',
    ];
}
