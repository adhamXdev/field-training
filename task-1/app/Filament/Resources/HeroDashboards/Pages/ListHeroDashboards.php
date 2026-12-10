<?php

namespace App\Filament\Resources\HeroDashboards\Pages;

use App\Filament\Resources\HeroDashboards\HeroDashboardResource;
use Filament\Resources\Pages\ListRecords;

class ListHeroDashboards extends ListRecords
{
    protected static string $resource = HeroDashboardResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
