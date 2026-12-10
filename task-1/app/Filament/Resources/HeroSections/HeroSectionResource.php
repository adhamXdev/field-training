<?php

namespace App\Filament\Resources\HeroSections;

use App\Filament\Resources\HeroSections\Pages\EditHeroSection;
use App\Filament\Resources\HeroSections\Pages\ListHeroSections;
use App\Filament\Resources\HeroSections\Schemas\HeroSectionForm;
use App\Filament\Resources\HeroSections\Tables\HeroSectionsTable;
use App\Models\HeroSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HeroSectionResource extends Resource
{
    protected static ?string $model = HeroSection::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedHome;

    protected static ?int $navigationSort = 3;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar'
            ? 'القسم الرئيسي'
            : 'Hero Section';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    public static function getNavigationLabel(): string
    {
        return static::getModelLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return HeroSectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroSectionsTable::configure($table);
    }

    // Prevent creating duplicate hero sections
    public static function canCreate(): bool
    {
        return false;
    }

    // Prevent deleting the main hero section
    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getNavigationUrl(): string
    {
        $hero = HeroSection::query()->first();

        return $hero
            ? static::getUrl('edit', ['record' => $hero])
            : static::getUrl('index');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeroSections::route('/'),
            'edit' => EditHeroSection::route('/{record}/edit'),
        ];
    }
}
