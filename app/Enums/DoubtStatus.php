<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Whether a doubt is still open or has found an answer.
 */
enum DoubtStatus: string implements HasLabel
{
    case Open = 'open';
    case Resolved = 'resolved';

    public function getLabel(): string
    {
        return ui('journal.doubt_status.'.$this->value);
    }
}
