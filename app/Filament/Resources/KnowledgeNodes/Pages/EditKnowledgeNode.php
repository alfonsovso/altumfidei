<?php

namespace App\Filament\Resources\KnowledgeNodes\Pages;

use App\Filament\Resources\KnowledgeNodes\KnowledgeNodeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditKnowledgeNode extends EditRecord
{
    protected static string $resource = KnowledgeNodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
