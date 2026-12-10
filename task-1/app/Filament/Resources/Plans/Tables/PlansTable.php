<?php

namespace App\Filament\Resources\Plans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PlansTable
{
    public static function configure(Table $clearwaveTable): Table
    {
        return $clearwaveTable
            ->columns([
                TextColumn::make('slug')
                    ->label(fn () => self::panelText('رمز الخطة', 'Plan Code'))
                    ->searchable(),

                TextColumn::make('monthly_price')
                    ->label(fn () => self::panelText('السعر الشهري', 'Monthly Price'))
                    ->money('USD', locale: 'en')
                    ->sortable(),

                TextColumn::make('annual_monthly_price')
                    ->label(fn () => self::panelText('السعر الشهري السنوي', 'Annual Monthly Price'))
                    ->money('USD', locale: 'en')
                    ->sortable(),

                IconColumn::make('is_popular')
                    ->label(fn () => self::panelText('خطة مميزة', 'Featured Plan'))
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label(fn () => self::panelText('حالة الخطة', 'Plan Status'))
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label(fn () => self::panelText('ترتيب العرض', 'Display Order'))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(fn () => self::panelText('تاريخ الإضافة', 'Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(fn () => self::panelText('آخر تعديل', 'Last Updated'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([])

            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function panelText(string $arabicText, string $englishText): string
    {
        return app()->getLocale() === 'ar'
            ? $arabicText
            : $englishText;
    }
}
