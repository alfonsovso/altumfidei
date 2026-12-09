<?php

namespace App\Filament\Resources\LearningResources\Pages;

use App\Filament\Resources\LearningResources\LearningResourceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLearningResource extends CreateRecord
{
    protected static string $resource = LearningResourceResource::class;
}
