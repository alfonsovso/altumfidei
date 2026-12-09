<?php

namespace App\Models;

use App\Enums\CommentKind;
use App\Models\Contracts\Commentable;
use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A reader's comment, reply or proposed correction. Shown only once approved.
 *
 * @property int $id
 * @property string $commentable_type
 * @property int $commentable_id
 * @property int|null $parent_id
 * @property int $user_id
 * @property CommentKind $kind
 * @property string $body
 * @property string|null $source
 * @property bool $is_approved
 * @property bool $is_accepted
 * @property-read (Model&Commentable)|null $commentable
 * @property-read User|null $user
 */
#[Fillable(['commentable_type', 'commentable_id', 'parent_id', 'user_id', 'kind', 'body', 'source', 'is_approved', 'is_accepted'])]
class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'kind' => CommentKind::class,
            'is_approved' => 'boolean',
            'is_accepted' => 'boolean',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function commentable(): MorphTo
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

    /**
     * @return BelongsTo<Comment, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function isCorrection(): bool
    {
        return $this->kind === CommentKind::Correction;
    }

    public function targetLabel(): ?string
    {
        $target = $this->commentable;

        return $target instanceof Commentable ? $target->label() : null;
    }
}
