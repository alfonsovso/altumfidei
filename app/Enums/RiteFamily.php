<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The six liturgical traditions of the Catholic Church (CIC 1203).
 */
enum RiteFamily: string implements HasLabel
{
    case Latin = 'latin';
    case Alexandrian = 'alexandrian';
    case Antiochene = 'antiochene';
    case Armenian = 'armenian';
    case Chaldean = 'chaldean';
    case Byzantine = 'byzantine';

    public function getLabel(): string
    {
        return ui('churches.traditions.'.$this->value);
    }
}
