<?php

namespace App\Filament\Resources\HeroSections\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeroSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(self::fieldText('Title', 'العنوان'))
                    ->wrap(),

                TextColumn::make('highlight')
                    ->label(self::fieldText('Highlighted Title', 'العنوان المميز'))
                    ->wrap(),

                TextColumn::make('updated_at')
                    ->label(self::fieldText('Last Updated', 'آخر تحديث'))
                    ->dateTime(),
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
