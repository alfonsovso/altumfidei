<?php

namespace App\Filament\Resources\KnowledgeNodes\Pages;

use App\Filament\Resources\KnowledgeNodes\KnowledgeNodeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKnowledgeNodes extends ListRecords
{
    protected static string $resource = KnowledgeNodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
