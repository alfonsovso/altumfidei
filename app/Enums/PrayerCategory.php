<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PrayerCategory: string implements HasLabel
{
    case Essential = 'essential';
    case Marian = 'marian';
    case Daily = 'daily';
    case Eucharistic = 'eucharistic';
    case Saints = 'saints';

    public function getLabel(): string
    {
        return ui('prayers.categories.'.$this->value);
    }
}
