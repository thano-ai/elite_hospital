<?php

namespace App\Filament\Resources\SidebarRecommendationResource\Pages;

use App\Filament\Resources\SidebarRecommendationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSidebarRecommendation extends EditRecord
{
    protected static string $resource = SidebarRecommendationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
