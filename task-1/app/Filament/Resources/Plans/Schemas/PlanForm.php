<?php

namespace App\Filament\Resources\Plans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PlanForm
{
    public static function configure(Schema $clearwaveForm): Schema
    {
        return $clearwaveForm
            ->components([

                TextInput::make('name')
                    ->label(fn () => self::fieldText(
                        'اسم الخطة', 'Plan Name'
                    ))
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label(fn () => self::fieldText(
                        'رمز الخطة', 'Plan Code'
                    ))
                    ->required()
                    ->unique(ignoreRecord: true),

                Textarea::make('description')
                    ->label(fn () => self::fieldText(
                        'وصف الخطة', 'Plan Description'
                    ))
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('monthly_price')
                    ->label(fn () => self::fieldText(
                        'السعر الشهري', 'Monthly Price'
                    ))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$'),

                TextInput::make('annual_monthly_price')
                    ->label(fn () => self::fieldText(
                        'السعر الشهري السنوي', 'Annual Monthly Price'
                    ))
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$'),

                Repeater::make('features')
                    ->label(fn () => self::fieldText(
                        'مميزات الخطة', 'Plan Features'
                    ))
                    ->simple(
                        TextInput::make('feature')
                            ->required()
                    )
                    ->addActionLabel(fn () => self::fieldText(
                        'إضافة ميزة', 'Add Feature'
                    ))
                    ->defaultItems(1)
                    ->minItems(1)
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_popular')
                    ->label(fn () => self::fieldText(
                        'خطة مميزة', 'Featured Plan'
                    ))
                    ->default(false),

                Toggle::make('is_active')
                    ->label(fn () => self::fieldText(
                        'إظهار الخطة في الموقع', 'Show on Website'
                    ))
                    ->default(true),

                TextInput::make('sort_order')
                    ->label(fn () => self::fieldText(
                        'ترتيب العرض', 'Display Order'
                    ))
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->default(0),
            ]);
    }

    private static function fieldText(
        string $arabicLabel,
        string $englishLabel
    ): string
    {
        return app()->getLocale() === 'ar'
            ? $arabicLabel
            : $englishLabel;
    }
}
