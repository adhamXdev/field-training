<?php

namespace App\Filament\Widgets;

use App\Models\Plan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClearwaveSummary extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalClearwavePlans = Plan::count();

        $activeClearwavePlans = Plan::where('is_active', true)->count();

        $featuredClearwavePlans = Plan::where('is_popular', true)->count();

        $arabicPanel = app()->getLocale() === 'ar';

        return [
            Stat::make(
                $arabicPanel ? 'إجمالي الخطط' : 'Total Plans',
                $totalClearwavePlans
            )
                ->description(
                    $arabicPanel ? 'جميع خطط موقع Clearwave' : 'All Clearwave pricing plans'
                )
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),

            Stat::make(
                $arabicPanel ? 'الخطط النشطة' : 'Active Plans',
                $activeClearwavePlans
            )
                ->description(
                    $arabicPanel ? 'الخطط الظاهرة على الموقع' : 'Available on the website'
                )
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(
                $arabicPanel ? 'الخطط المميزة' : 'Featured Plans',
                $featuredClearwavePlans
            )
                ->description(
                    $arabicPanel ? 'الخطط التي تم تمييزها' : 'Highlighted pricing plans'
                )
                ->descriptionIcon('heroicon-m-star')
                ->color('primary'),
        ];
    }
}
