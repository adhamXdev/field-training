<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('question')
                    ->label(self::fieldText('Question', 'السؤال'))
                    ->wrap()
                    ->searchable(
                        query: fn ($query, string $search) =>
                            $query->whereTranslationLike(
                                'question',
                                "%{$search}%",
                                app()->getLocale()
                            )
                    ),

                TextColumn::make('answer')
                    ->label(self::fieldText('Answer', 'الإجابة'))
                    ->limit(60)
                    ->wrap(),

                TextColumn::make('sort_order')
                    ->label(self::fieldText('Sort Order', 'الترتيب'))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(self::fieldText('Active', 'مفعّل'))
                    ->boolean(),

            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([

                TernaryFilter::make('is_active')
                    ->label(self::fieldText('Status', 'الحالة')),

            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function fieldText(
        string $english,
        string $arabic
    ): string {
        return app()->getLocale() === 'ar'
            ? $arabic
            : $english;
    }
}
