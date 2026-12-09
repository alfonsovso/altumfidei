<?php

namespace App\Models\Concerns;

use App\Support\CatechismParagraphs;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Paragraph numbers of the Catechism (CIC) referenced by a record, stored as a JSON array of ints.
 *
 * Accepts ints, numeric strings or ranges ("27-30") and always stores a sorted list of unique ints.
 */
trait HasCatechismRefs
{
    public function initializeHasCatechismRefs(): void
    {
        $this->mergeCasts(['catechism_refs' => 'array']);
    }

    /**
     * @return Attribute<never, string|null>
     */
    protected function catechismRefs(): Attribute
    {
        return Attribute::make(
            set: function (mixed $value): ?string {
                $values = is_array($value) ? $value : ($value === null ? [] : [$value]);
                $numbers = CatechismParagraphs::parse(implode(',', array_map('strval', $values)));

                return $numbers === [] ? null : (string) json_encode($numbers);
            },
        );
    }

    /**
     * @return array<int, int>
     */
    public function catechismNumbers(): array
    {
        return array_map('intval', $this->catechism_refs ?? []);
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeReferencingParagraph(Builder $query, int $number): void
    {
        $query->whereJsonContains('catechism_refs', $number);
    }
}
