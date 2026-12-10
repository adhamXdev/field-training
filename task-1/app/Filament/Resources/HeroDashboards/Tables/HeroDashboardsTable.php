<?php

namespace App\Filament\Resources\HeroDashboards\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeroDashboardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(self::fieldText('Title', 'العنوان')),

                TextColumn::make('task_rate')
                    ->label(self::fieldText('Task Rate', 'معدل الإنجاز'))
                    ->suffix('%'),

                TextColumn::make('active_users')
                    ->label(self::fieldText('Active Users', 'المستخدمون النشطون'))
                    ->suffix('k'),

                TextColumn::make('saved_hours')
                    ->label(self::fieldText('Saved Hours', 'الساعات الموفرة'))
                    ->suffix('h'),

                TextColumn::make('output_percentage')
                    ->label(self::fieldText('Output', 'الإنتاجية'))
                    ->suffix('%'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }

    private static function fieldText(string $en, string $ar): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}
