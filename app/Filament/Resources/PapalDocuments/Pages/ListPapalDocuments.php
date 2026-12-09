<?php

namespace App\Filament\Resources\PapalDocuments\Pages;

use App\Filament\Resources\PapalDocuments\PapalDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPapalDocuments extends ListRecords
{
    protected static string $resource = PapalDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
