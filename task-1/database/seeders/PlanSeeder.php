<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Lang;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'key' => 'starter',
                'monthly_price' => 20,
                'annual_monthly_price' => 13,
                'is_popular' => false,
                'sort_order' => 1,
                'feature_count' => 5,
            ],
            [
                'slug' => 'professional',
                'key' => 'pro',
                'monthly_price' => 60,
                'annual_monthly_price' => 39,
                'is_popular' => true,
                'sort_order' => 2,
                'feature_count' => 6,
            ],
            [
                'slug' => 'enterprise',
                'key' => 'ent',
                'monthly_price' => 150,
                'annual_monthly_price' => 98,
                'is_popular' => false,
                'sort_order' => 3,
                'feature_count' => 6,
            ],
        ];

        foreach ($plans as $item) {

            // حفظ سعر الخطط والاعدادات الاساسية
            $plan = Plan::updateOrCreate(
                [
                    'slug' => $item['slug'],
                ],
                [
                    'monthly_price' => $item['monthly_price'],
                    'annual_monthly_price' => $item['annual_monthly_price'],
                    'is_popular' => $item['is_popular'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ]
            );

            // حفظ لغتين الترجمة العربي والانجليزي 
            foreach (['en', 'ar'] as $locale) {

                $features = [];

                for ($i = 1; $i <= $item['feature_count']; $i++) {
                    $features[] = Lang::get(
                        "site.plan_{$item['key']}_feature_{$i}",
                        [],
                        $locale
                    );
                }

                $translation = $plan->translateOrNew($locale);

                $translation->name = Lang::get(
                    "site.plan_{$item['key']}_name",
                    [],
                    $locale
                );

                $translation->description = Lang::get(
                    "site.plan_{$item['key']}_description",
                    [],
                    $locale
                );

                $translation->features = $features;
            }

            //Astrotomic حفظ الترجمة عن طريق 
            $plan->save();
        }

        $this->command->info(
            'Three pricing plans and their translations saved!'
        );
    }
}
