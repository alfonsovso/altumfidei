<?php

namespace App\Filament\Resources\PrayerIntentions\Pages;

use App\Filament\Resources\PrayerIntentions\PrayerIntentionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPrayerIntentions extends ListRecords
{
    protected static string $resource = PrayerIntentionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
