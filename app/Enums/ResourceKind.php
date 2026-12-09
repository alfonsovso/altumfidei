<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ResourceKind: string implements HasLabel
{
    case Book = 'book';
    case Document = 'document';
    case Website = 'website';
    case Podcast = 'podcast';
    case Video = 'video';
    case App = 'app';

    public function getLabel(): string
    {
        return ui('resources.kinds.'.$this->value);
    }
}
