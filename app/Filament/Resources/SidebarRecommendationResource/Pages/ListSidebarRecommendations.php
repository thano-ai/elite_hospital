<?php

namespace App\Filament\Resources\SidebarRecommendationResource\Pages;

use App\Filament\Resources\SidebarRecommendationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSidebarRecommendations extends ListRecords
{
    protected static string $resource = SidebarRecommendationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
