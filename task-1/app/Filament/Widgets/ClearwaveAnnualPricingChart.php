<?php

namespace App\Filament\Widgets;

use App\Models\Plan;
use Filament\Widgets\ChartWidget;

class ClearwaveAnnualPricingChart extends ChartWidget
{
    protected ?string $pollingInterval = null;

    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        return app()->getLocale() === 'ar'
            ? 'أسعار الخطط عند الاشتراك السنوي'
            : 'Annual Plan Prices';
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $clearwavePlans = Plan::with('translations')
            ->orderBy('sort_order')
            ->get();

        $arabicMode = app()->getLocale() === 'ar';

        $planNames = $clearwavePlans->map(function ($plan) {
            return $plan->translate(app()->getLocale())?->name
                ?? $plan->slug;
        })->all();

        return [
            'datasets' => [
                [
                    'label' => $arabicMode
                        ? 'السعر لكل شهر ($)'
                        : 'Price Per Month ($)',

                    'data' => $clearwavePlans
                        ->pluck('annual_monthly_price')
                        ->map(fn ($price) => (float) $price)
                        ->all(),

                    'backgroundColor' => '#5BBFB5',
                    'borderColor' => '#2A9D8F',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                    'maxBarThickness' => 65,
                ],
            ],

            'labels' => $planNames,
        ];
    }
}
