<?php

namespace App\Models;

use App\Models\Concerns\HasCatechismRefs;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\GlossaryTermFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $slug
 * @property array<int, int>|null $catechism_refs
 */
#[Fillable(['slug', 'term', 'definition', 'catechism_refs'])]
class GlossaryTerm extends Model implements Translatable
{
    /** @use HasFactory<GlossaryTermFactory> */
    use HasCatechismRefs, HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['term', 'definition'];

    public function label(): string
    {
        return (string) $this->translate('term');
    }

    /**
     * First letter of the term in the current locale, without accents, for the A–Z index.
     */
    public function initial(): string
    {
        return Str::upper(Str::substr(Str::ascii($this->label()), 0, 1));
    }
}
