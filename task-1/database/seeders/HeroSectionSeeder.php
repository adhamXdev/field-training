<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate hero sections
        if (HeroSection::exists()) {
            return;
        }

        DB::transaction(function () {

            $hero = HeroSection::create([
                'button_url' => '#',
                'demo_url' => '#screens',
            ]);

            // Save original English and Arabic content
            foreach (['en', 'ar'] as $locale) {

                $translation = $hero->translateOrNew($locale);

                $translation->badge_before = Lang::get('site.hero_badge_before', [], $locale);
                $translation->badge_rank = Lang::get('site.hero_badge_rank', [], $locale);
                $translation->badge_after = Lang::get('site.hero_badge_after', [], $locale);

                $translation->title = Lang::get('site.hero_title', [], $locale);
                $translation->highlight = Lang::get('site.hero_highlight', [], $locale);
                $translation->description = Lang::get('site.hero_description', [], $locale);

                $translation->button_text = Lang::get('site.hero_button', [], $locale);
                $translation->demo_text = Lang::get('site.hero_demo', [], $locale);

                $translation->trust_1 = Lang::get('site.hero_trust_1', [], $locale);
                $translation->trust_2 = Lang::get('site.hero_trust_2', [], $locale);
                $translation->trust_3 = Lang::get('site.hero_trust_3', [], $locale);
            }

            $hero->save();
        });
    }
}
