<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Kind of entry in a reader's private notebook.
 */
enum NoteKind: string implements HasLabel
{
    case Free = 'free';
    case Lectio = 'lectio';
    case Discernment = 'discernment';

    public function getLabel(): string
    {
        return ui('notes.kinds.'.$this->value);
    }
}
