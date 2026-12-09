<?php

namespace App\Models\Contracts;

use App\Models\Concerns\HasCommunity;

/**
 * Content that readers can comment on, correct and rate.
 *
 * @see HasCommunity
 */
interface Commentable
{
    /** Short alias used in URLs and in the morph map ("reflection", "question", "lesson"). */
    public static function communityAlias(): string;

    /** Only published content is open to the community. */
    public function isOpenToCommunity(): bool;

    public function communityUrl(): string;

    public function label(): string;
}
