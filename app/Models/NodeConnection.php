<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\NodeConnectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $source_id
 * @property int $target_id
 * @property-read KnowledgeNode|null $source null when the node is in the trash
 * @property-read KnowledgeNode|null $target null when the node is in the trash
 */
#[Fillable(['source_id', 'target_id', 'relation'])]
class NodeConnection extends Model implements Translatable
{
    /** @use HasFactory<NodeConnectionFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['relation'];

    /**
     * @return BelongsTo<KnowledgeNode, $this>
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(KnowledgeNode::class, 'source_id');
    }

    /**
     * @return BelongsTo<KnowledgeNode, $this>
     */
    public function target(): BelongsTo
    {
        return $this->belongsTo(KnowledgeNode::class, 'target_id');
    }
}
