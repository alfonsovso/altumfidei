<?php

namespace App\Filament;

use Filament\Support\Contracts\HasLabel;

enum NavigationGroup implements HasLabel
{
    case Formation;
    case Website;
    case Administration;

    public function getLabel(): string
    {
        return match ($this) {
            self::Formation => __('admin.groups.formation'),
            self::Website => __('admin.groups.website'),
            self::Administration => __('admin.groups.administration'),
        };
    }
}
