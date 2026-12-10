<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;

class HeroSection extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = [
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

    protected $fillable = [
        'button_url',
        'demo_url',
    ];
}
