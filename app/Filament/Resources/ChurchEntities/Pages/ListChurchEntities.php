<?php

namespace App\Filament\Resources\ChurchEntities\Pages;

use App\Filament\Resources\ChurchEntities\ChurchEntityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChurchEntities extends ListRecords
{
    protected static string $resource = ChurchEntityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
