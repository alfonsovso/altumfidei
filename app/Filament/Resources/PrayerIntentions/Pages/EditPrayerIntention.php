<?php

namespace App\Filament\Resources\PrayerIntentions\Pages;

use App\Filament\Resources\PrayerIntentions\PrayerIntentionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPrayerIntention extends EditRecord
{
    protected static string $resource = PrayerIntentionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
