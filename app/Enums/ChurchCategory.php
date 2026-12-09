<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The Catholic Churches sui iuris, the religious orders and the ecclesial movements.
 */
enum ChurchCategory: string implements HasLabel
{
    case Church = 'church';
    case Order = 'order';
    case Movement = 'movement';

    public function getLabel(): string
    {
        return ui('churches.categories.'.$this->value);
    }
}
