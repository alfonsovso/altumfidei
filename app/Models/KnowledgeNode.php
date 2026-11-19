<?php

namespace App\Models;

use App\Enums\NodeType;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\KnowledgeNodeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property NodeType $type
 * @property string $slug
 * @property string|null $reference
 * @property string|null $url
 */
#[Fillable(['type', 'slug', 'title', 'description', 'reference', 'url'])]
class KnowledgeNode extends Model implements Translatable
{
    /** @use HasFactory<KnowledgeNodeFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'type' => NodeType::class,
        ];
    }

    /**
     * @return BelongsToMany<Topic, $this>
     */
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    /**
     * @return HasMany<NodeConnection, $this>
     */
    public function outgoingConnections(): HasMany
    {
        return $this->hasMany(NodeConnection::class, 'source_id');
    }

    /**
     * @return HasMany<NodeConnection, $this>
     */
    public function incomingConnections(): HasMany
    {
        return $this->hasMany(NodeConnection::class, 'target_id');
    }

    /**
     * Every node directly connected to this one, in either direction.
     *
     * @return Collection<int, array{node: KnowledgeNode, relation: string|null}>
     */
    public function neighbours(): Collection
    {
        $outgoing = $this->outgoingConnections()->with('target')->get()
            ->map(fn (NodeConnection $c): array => ['node' => $c->target, 'relation' => $c->translate('relation')]);

        $incoming = $this->incomingConnections()->with('source')->get()
            ->map(fn (NodeConnection $c): array => ['node' => $c->source, 'relation' => $c->translate('relation')]);

        // Skip connections whose other end is in the trash.
        return $outgoing->concat($incoming)->filter(fn (array $item): bool => $item['node'] !== null)->values();
    }

    public function label(): string
    {
        return (string) $this->translate('title');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
