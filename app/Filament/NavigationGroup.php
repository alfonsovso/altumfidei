<?php

namespace App\Filament;

use Filament\Support\Contracts\HasLabel;

enum NavigationGroup implements HasLabel
{
    case Formation;
    case School;
    case Study;
    case Community;
    case Website;
    case Administration;

    public function getLabel(): string
    {
        return match ($this) {
            self::Formation => __('admin.groups.formation'),
            self::School => __('admin.groups.school'),
            self::Study => __('admin.groups.study'),
            self::Community => __('admin.groups.community'),
            self::Website => __('admin.groups.website'),
            self::Administration => __('admin.groups.administration'),
        };
    }
}
