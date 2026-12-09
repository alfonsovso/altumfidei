<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Kind of papal document.
 */
enum DocumentKind: string implements HasLabel
{
    case Encyclical = 'encyclical';
    case Exhortation = 'exhortation';
    case Constitution = 'constitution';
    case Letter = 'letter';
    case MotuProprio = 'motu_proprio';

    public function getLabel(): string
    {
        return ui('popes.kinds.'.$this->value);
    }
}
