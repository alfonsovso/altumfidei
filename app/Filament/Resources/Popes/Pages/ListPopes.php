<?php

namespace App\Filament\Resources\Popes\Pages;

use App\Filament\Resources\Popes\PopeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPopes extends ListRecords
{
    protected static string $resource = PopeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
