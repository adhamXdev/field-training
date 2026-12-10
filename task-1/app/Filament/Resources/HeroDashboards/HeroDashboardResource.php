<?php

namespace App\Filament\Resources\HeroDashboards;

use App\Filament\Resources\HeroDashboards\Pages\EditHeroDashboard;
use App\Filament\Resources\HeroDashboards\Pages\ListHeroDashboards;
use App\Filament\Resources\HeroDashboards\Schemas\HeroDashboardForm;
use App\Filament\Resources\HeroDashboards\Tables\HeroDashboardsTable;
use App\Models\HeroDashboard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HeroDashboardResource extends Resource
{
    protected static ?string $model = HeroDashboard::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedChartBar;

    protected static ?int $navigationSort = 4;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar'
            ? 'الداشبورد التوضيحي'
            : 'Hero Dashboard';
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
        return HeroDashboardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroDashboardsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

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
        $dashboard = HeroDashboard::query()->first();

        return $dashboard
            ? static::getUrl('edit', ['record' => $dashboard])
            : static::getUrl('index');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeroDashboards::route('/'),
            'edit' => EditHeroDashboard::route('/{record}/edit'),
        ];
    }
}
