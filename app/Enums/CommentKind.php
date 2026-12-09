<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * A plain comment or a proposed correction with its source.
 */
enum CommentKind: string implements HasLabel
{
    case Comment = 'comment';
    case Correction = 'correction';

    public function getLabel(): string
    {
        return ui('comments.kinds.'.$this->value);
    }
}
