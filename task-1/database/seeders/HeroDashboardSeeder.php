<?php

namespace Database\Seeders;

use App\Models\HeroDashboard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class HeroDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate dashboard records
        if (HeroDashboard::exists()) {
            return;
        }

        DB::transaction(function () {

            // Save original dashboard values
            $dashboard = HeroDashboard::create([
                'chart_values' => [35, 55, 42, 75, 60, 88, 70, 92],

                'task_rate' => 94,
                'active_users' => 2.4,
                'saved_hours' => 18,

                'task_rate_change' => 12,
                'active_users_change' => 8,
                'saved_hours_change' => 24,

                'output_percentage' => 34,
            ]);

            // Save original English and Arabic translations
            foreach (['en', 'ar'] as $locale) {

                $translation = $dashboard->translateOrNew($locale);

                $translation->title = Lang::get('site.dashboard_title', [], $locale);

                $translation->live = Lang::get('site.dashboard_live', [], $locale);

                $translation->task_rate_label = Lang::get('site.dashboard_task_rate', [], $locale);

                $translation->active_users_label = Lang::get('site.dashboard_active_users', [], $locale);

                $translation->saved_label = Lang::get('site.dashboard_saved', [], $locale);

                $translation->integration = Lang::get('site.dashboard_integration', [], $locale);

                $translation->slack = Lang::get('site.dashboard_slack', [], $locale);

                $translation->output_label = Lang::get('site.dashboard_output', [], $locale);
            }

            $dashboard->save();
        });
    }
}
