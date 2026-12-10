<?php

namespace App\Filament\Resources\HeroDashboards\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroDashboardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make(self::fieldText('Dashboard Header', 'عنوان الداشبورد'))
                    ->schema([
                        TextInput::make('title')
                            ->label(self::fieldText('Title', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('live')
                            ->label(self::fieldText('Status', 'الحالة'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(self::fieldText('Chart Values', 'قيم الرسم البياني'))
                    ->schema([
                        Repeater::make('chart_values')
                            ->label(self::fieldText('Chart Bars', 'أعمدة الرسم البياني'))
                            ->simple(
                                TextInput::make('value')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->required()
                                    ->suffix('%')
                            )
                            ->minItems(8)
                            ->maxItems(8)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->grid(4)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make(self::fieldText('Task Rate', 'معدل إنجاز المهام'))
                    ->schema([
                        TextInput::make('task_rate_label')
                            ->label(self::fieldText('Label', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('task_rate')
                            ->label(self::fieldText('Value', 'القيمة'))
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->required(),

                        TextInput::make('task_rate_change')
                            ->label(self::fieldText('Change', 'نسبة التغير'))
                            ->numeric()
                            ->integer()
                            ->suffix('%')
                            ->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make(self::fieldText('Active Users', 'المستخدمون النشطون'))
                    ->schema([
                        TextInput::make('active_users_label')
                            ->label(self::fieldText('Label', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('active_users')
                            ->label(self::fieldText('Value in Thousands', 'القيمة بالآلاف'))
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(999999.99)
                            ->step(0.01)
                            ->suffix('k')
                            ->required(),

                        TextInput::make('active_users_change')
                            ->label(self::fieldText('Change', 'نسبة التغير'))
                            ->numeric()
                            ->integer()
                            ->suffix('%')
                            ->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make(self::fieldText('Saved Hours', 'الساعات الموفرة'))
                    ->schema([
                        TextInput::make('saved_label')
                            ->label(self::fieldText('Label', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('saved_hours')
                            ->label(self::fieldText('Hours', 'عدد الساعات'))
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->suffix('h')
                            ->required(),

                        TextInput::make('saved_hours_change')
                            ->label(self::fieldText('Change', 'نسبة التغير'))
                            ->numeric()
                            ->integer()
                            ->suffix('%')
                            ->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make(self::fieldText('Integration', 'التكامل'))
                    ->schema([
                        TextInput::make('integration')
                            ->label(self::fieldText('Title', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('slack')
                            ->label(self::fieldText('Description', 'الوصف'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(self::fieldText('Output', 'الإنتاجية'))
                    ->schema([
                        TextInput::make('output_label')
                            ->label(self::fieldText('Label', 'العنوان'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('output_percentage')
                            ->label(self::fieldText('Percentage', 'النسبة المئوية'))
                            ->numeric()
                            ->integer()
                            ->suffix('%')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    private static function fieldText(string $en, string $ar): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}
