<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One reader's 1–5 star rating of a reflection, question or lesson.
 *
 * @property int $id
 * @property int $user_id
 * @property int $stars
 */
#[Fillable(['user_id', 'rateable_type', 'rateable_id', 'stars'])]
class Rating extends Model
{
    protected function casts(): array
    {
        return [
            'stars' => 'integer',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function rateable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
