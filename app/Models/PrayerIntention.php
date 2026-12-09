<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An intention on the prayer wall. Others can say "I prayed for this".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $body
 * @property bool $is_anonymous
 * @property bool $is_approved
 * @property int $prayers_count
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'body', 'is_anonymous', 'is_approved', 'prayers_count'])]
class PrayerIntention extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'is_approved' => 'boolean',
            'prayers_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<PrayerIntention>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('is_approved', true);
    }

    public function authorName(): ?string
    {
        return $this->is_anonymous ? null : $this->user?->name;
    }
}
