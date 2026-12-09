<?php

namespace App\Models;

use App\Enums\NoteKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An entry of a reader's private notebook: free notes, lectio divina or discernment.
 * Only its owner can see it; it has no admin screen on purpose.
 *
 * @property int $id
 * @property int $user_id
 * @property NoteKind $kind
 * @property string|null $title
 * @property string|null $body
 * @property array<string, string|null>|null $data
 */
#[Fillable(['kind', 'title', 'body', 'data'])]
class PersonalNote extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'kind' => NoteKind::class,
            'data' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
