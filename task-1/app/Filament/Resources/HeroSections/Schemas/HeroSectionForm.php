<?php

namespace App\Filament\Resources\HeroSections\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Main content
                Section::make(self::fieldText('Main Content', 'المحتوى الرئيسي'))
                    ->schema([
                        TextInput::make('title')
                            ->label(self::fieldText('Title', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('highlight')
                            ->label(self::fieldText('Highlighted Title', 'العنوان المميز'))
                            ->required()
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label(self::fieldText('Description', 'الوصف'))
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // Hero badge
                Section::make(self::fieldText('Hero Badge', 'الشارة العلوية'))
                    ->schema([
                        TextInput::make('badge_before')
                            ->label(self::fieldText('Beginning', 'بداية النص'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('badge_rank')
                            ->label(self::fieldText('Highlighted Text', 'النص المميز'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('badge_after')
                            ->label(self::fieldText('Ending', 'نهاية النص'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // Hero buttons
                Section::make(self::fieldText('Buttons', 'الأزرار'))
                    ->schema([
                        TextInput::make('button_text')
                            ->label(self::fieldText('Primary Button Text', 'نص الزر الرئيسي'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('button_url')
                            ->label(self::fieldText('Primary Button Link', 'رابط الزر الرئيسي'))
                            ->required()
                            ->maxLength(255)
                            ->regex('/^(?:#[A-Za-z0-9_-]*|\/(?!\/)[^\s]*|https?:\/\/[^\s]+)$/i'),

                        TextInput::make('demo_text')
                            ->label(self::fieldText('Demo Button Text', 'نص زر العرض'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('demo_url')
                            ->label(self::fieldText('Demo Button Link', 'رابط زر العرض'))
                            ->required()
                            ->maxLength(255)
                            ->regex('/^(?:#[A-Za-z0-9_-]*|\/(?!\/)[^\s]*|https?:\/\/[^\s]+)$/i'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // Trust indicators
                Section::make(self::fieldText('Trust Indicators', 'مؤشرات الثقة'))
                    ->schema([
                        TextInput::make('trust_1')
                            ->label(self::fieldText('First Indicator', 'المؤشر الأول'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('trust_2')
                            ->label(self::fieldText('Second Indicator', 'المؤشر الثاني'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('trust_3')
                            ->label(self::fieldText('Third Indicator', 'المؤشر الثالث'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    private static function fieldText(string $en, string $ar): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}
