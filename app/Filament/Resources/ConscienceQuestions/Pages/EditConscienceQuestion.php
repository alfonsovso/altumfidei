<?php

namespace App\Filament\Resources\ConscienceQuestions\Pages;

use App\Filament\Resources\ConscienceQuestions\ConscienceQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditConscienceQuestion extends EditRecord
{
    protected static string $resource = ConscienceQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
