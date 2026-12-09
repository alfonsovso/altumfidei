<?php

namespace App\Filament\Resources\PapalDocuments\Pages;

use App\Filament\Resources\PapalDocuments\PapalDocumentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPapalDocument extends EditRecord
{
    protected static string $resource = PapalDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
