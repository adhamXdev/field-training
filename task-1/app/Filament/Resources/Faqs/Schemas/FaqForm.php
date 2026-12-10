<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('question')
                    ->label(self::fieldText('Question', 'السؤال'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('answer')
                    ->label(self::fieldText('Answer', 'الإجابة'))
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label(self::fieldText('Sort Order', 'ترتيب الظهور'))
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label(self::fieldText('Active', 'مفعّل'))
                    ->default(true),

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
