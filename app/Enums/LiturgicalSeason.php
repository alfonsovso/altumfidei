<?php

namespace App\Enums;

enum LiturgicalSeason: string
{
    case Advent = 'advent';
    case Christmas = 'christmas';
    case Ordinary = 'ordinary';
    case Lent = 'lent';
    case Triduum = 'triduum';
    case Easter = 'easter';

    public function label(): string
    {
        return ui('calendar.seasons.'.$this->value);
    }

    public function colorName(): string
    {
        return ui('calendar.colors.'.$this->colorKey());
    }

    public function colorKey(): string
    {
        return match ($this) {
            self::Advent, self::Lent => 'violet',
            self::Christmas, self::Easter => 'white',
            self::Ordinary => 'green',
            self::Triduum => 'red',
        };
    }

    public function hex(): string
    {
        return match ($this->colorKey()) {
            'violet' => '#5B3A7A',
            'white' => '#E9DFC4',
            'green' => '#3F6E5E',
            default => '#9E2B30',
        };
    }
}
