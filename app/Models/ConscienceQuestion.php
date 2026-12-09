<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\ConscienceQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A question of the examination of conscience, grouped by commandment (1–10).
 *
 * @property int $id
 * @property int $commandment
 * @property int $position
 */
#[Fillable(['commandment', 'question', 'position'])]
class ConscienceQuestion extends Model implements Translatable
{
    /** @use HasFactory<ConscienceQuestionFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['question'];

    protected function casts(): array
    {
        return [
            'commandment' => 'integer',
            'position' => 'integer',
        ];
    }

    /**
     * @param  Builder<ConscienceQuestion>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('commandment')->orderBy('position')->orderBy('id');
    }

    public function label(): string
    {
        return (string) $this->translate('question');
    }
}
