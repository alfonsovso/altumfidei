<?php

namespace App\Filament\Resources\ConscienceQuestions\Pages;

use App\Filament\Resources\ConscienceQuestions\ConscienceQuestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConscienceQuestions extends ListRecords
{
    protected static string $resource = ConscienceQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
