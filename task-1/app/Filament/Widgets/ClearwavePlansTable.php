<?php

namespace App\Filament\Widgets;

use App\Models\Plan;
use App\Filament\Resources\Plans\PlanResource;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class ClearwavePlansTable extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $clearwaveList): Table
    {
        $arabicPanel = app()->getLocale() === 'ar';

        return $clearwaveList
            ->heading(
                $arabicPanel ? 'نظرة عامة على الخطط' : 'Plans Overview'
            )

            ->query(
                Plan::query()
                    ->with('translations')
                    ->orderBy('sort_order')
            )

            ->columns([
                TextColumn::make('name')
                    ->label($arabicPanel ? 'اسم الخطة' : 'Plan Name')
                    ->state(fn (Plan $plan) =>
                        $plan->translate(app()->getLocale())?->name
                        ?? $plan->slug
                    )
                    ->weight('bold'),

                TextColumn::make('monthly_price')
                    ->label($arabicPanel ? 'السعر الشهري' : 'Monthly Price')
                    ->money('USD', locale: 'en')
                    ->sortable(),

                TextColumn::make('annual_monthly_price')
                    ->label($arabicPanel ? 'شهريًا بالاشتراك السنوي' : 'Annual Price / Month')
                    ->money('USD', locale: 'en')
                    ->sortable(),

                IconColumn::make('is_popular')
                    ->label($arabicPanel ? 'خطة مميزة' : 'Featured')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label($arabicPanel ? 'حالة الخطة' : 'Status')
                    ->boolean(),
            ])

            ->recordActions([
                Action::make('managePlan')
                    ->label($arabicPanel ? 'تعديل' : 'Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Plan $plan) =>
                        PlanResource::getUrl('edit', [
                            'record' => $plan,
                        ])
                    ),
            ])

            ->paginated(false);
    }
}
