<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum NodeType: string implements HasColor, HasLabel
{
    case Idea = 'idea';
    case Verse = 'verse';
    case Catechism = 'catechism';
    case Book = 'book';
    case Document = 'document';
    case Saint = 'saint';
    case Prayer = 'prayer';
    case Event = 'event';
    case Miracle = 'miracle';
    case Testimony = 'testimony';
    case Papal = 'papal';

    public function getLabel(): string
    {
        return __('nodes.types.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Idea, self::Event => 'gray',
            self::Verse, self::Miracle => 'warning',
            self::Catechism, self::Papal => 'primary',
            self::Book, self::Document => 'info',
            self::Saint, self::Testimony => 'success',
            self::Prayer => 'danger',
        };
    }

    /**
     * Hex color used by the public knowledge graph.
     */
    public function hex(): string
    {
        return match ($this) {
            self::Idea => '#8E8270',
            self::Verse => '#A0522D',
            self::Catechism => '#9E3B41',
            self::Book => '#3F6E5E',
            self::Document => '#5C6E91',
            self::Saint => '#C9A227',
            self::Prayer => '#8E5A9B',
            self::Event => '#7F8C8D',
            self::Miracle => '#D08C2E',
            self::Testimony => '#5F8A6E',
            self::Papal => '#E0C25A',
        };
    }
}
