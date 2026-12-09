<?php

namespace App\Models\Concerns;

use App\Models\Comment;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Threaded comments, proposed corrections and star ratings.
 */
trait HasCommunity
{
    /**
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * @return MorphMany<Rating, $this>
     */
    public function ratings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    /**
     * Approved top-level comments with their approved replies, oldest first.
     *
     * @return Collection<int, Comment>
     */
    public function approvedThread(): Collection
    {
        return $this->comments()
            ->whereNull('parent_id')
            ->where('is_approved', true)
            ->with(['user', 'replies' => fn ($q) => $q->where('is_approved', true)->with('user')->oldest()])
            ->oldest()
            ->get();
    }

    public function averageRating(): ?float
    {
        $average = $this->ratings()->avg('stars');

        return $average === null ? null : round((float) $average, 1);
    }
}
