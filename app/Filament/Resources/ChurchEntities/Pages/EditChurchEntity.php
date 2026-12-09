<?php

namespace App\Filament\Resources\ChurchEntities\Pages;

use App\Filament\Resources\ChurchEntities\ChurchEntityResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditChurchEntity extends EditRecord
{
    protected static string $resource = ChurchEntityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
