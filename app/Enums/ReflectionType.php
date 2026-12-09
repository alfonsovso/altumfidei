<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Kind of journal entry: a reflection, a doubt, a story or testimony, a personal prayer or "what God showed me".
 */
enum ReflectionType: string implements HasLabel
{
    case Reflection = 'reflection';
    case Doubt = 'doubt';
    case Story = 'story';
    case Prayer = 'prayer';
    case Revelation = 'revelation';

    public function getLabel(): string
    {
        return ui('journal.types.'.$this->value);
    }
}
