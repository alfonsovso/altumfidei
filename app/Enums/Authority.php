<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * How much weight a text carries: Church teaching (with its source), personal opinion or testimony.
 */
enum Authority: string implements HasLabel
{
    case Teaching = 'teaching';
    case Opinion = 'opinion';
    case Testimony = 'testimony';

    public function getLabel(): string
    {
        return ui('authority.'.$this->value);
    }
}
