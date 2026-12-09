<?php

namespace App\Support;

use App\Models\Contracts\Translatable;
use App\Models\GlossaryTerm;
use App\Models\KnowledgeNode;
use App\Models\LearningResource;
use App\Models\Prayer;
use App\Models\Question;
use App\Models\Reflection;
use App\Models\Saint;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Site-wide search, accent- and case-insensitive, in every language.
 *
 * The content of a personal journal is small, so records are filtered in PHP: this keeps
 * "eucaristia" matching "Eucaristía" on MySQL and SQLite alike.
 */
class SiteSearch
{
    public const MIN_LENGTH = 2;

    private const PER_GROUP = 12;

    /**
     * @param  array<int, int>  $readTopicIds  topics read by the visitor (unlocks saints)
     */
    public function __construct(private ?User $user = null, private array $readTopicIds = [], private bool $unlocksEverything = false) {}

    /**
     * @return Collection<string, Collection<int, array{title: string, url: string, excerpt: string|null}>>
     */
    public function search(string $query): Collection
    {
        $needle = self::normalize($query);

        if (Str::length($needle) < self::MIN_LENGTH) {
            return collect();
        }

        $groups = [
            ui('topic.label') => $this->match(Topic::query()->published()->get(), ['title', 'summary', 'content'], $needle,
                fn (Topic $t): array => [$t->translate('title'), route('topics.show', $t), $t->translate('summary')]),
            ui('journal.label') => $this->match(Reflection::query()->visibleTo($this->user)->latestFirst()->get(), ['title', 'excerpt', 'body'], $needle,
                fn (Reflection $r): array => [$r->label(), route('journal.show', $r), $r->translate('excerpt')], fn (Reflection $r): string => (string) $r->scripture_refs),
            ui('questions.label') => $this->match(Question::query()->published()->ordered()->get(), ['question', 'answer'], $needle,
                fn (Question $q): array => [$q->label(), route('questions.index').'#'.$q->slug, $q->translate('answer')]),
            ui('glossary.label') => $this->match(GlossaryTerm::query()->get(), ['term', 'definition'], $needle,
                fn (GlossaryTerm $t): array => [$t->label(), route('glossary.index').'#'.$t->slug, $t->translate('definition')]),
            ui('prayers.label') => $this->match(Prayer::query()->published()->ordered()->get(), ['title', 'text'], $needle,
                fn (Prayer $p): array => [$p->label(), route('prayers.show', $p), $p->translate('text')], fn (Prayer $p): string => (string) $p->latin_text),
            ui('saints.label') => $this->match($this->visibleSaints(), ['name', 'epithet', 'biography'], $needle,
                fn (Saint $s): array => [$s->label(), route('saints.show', $s), $s->translate('epithet')]),
            ui('node.label') => $this->match(KnowledgeNode::query()->get(), ['title', 'description'], $needle,
                fn (KnowledgeNode $n): array => [$n->label(), route('nodes.show', $n), $n->translate('description')], fn (KnowledgeNode $n): string => (string) $n->reference),
            ui('resources.label') => $this->match(LearningResource::query()->published()->ordered()->get(), ['title', 'description'], $needle,
                fn (LearningResource $r): array => [$r->label(), route('resources.index').'#resource-'.$r->id, $r->translate('description')], fn (LearningResource $r): string => (string) $r->author),
        ];

        return collect($groups)->filter(fn (Collection $items): bool => $items->isNotEmpty());
    }

    /**
     * Lowercase, accent-free, tag-free text for comparisons.
     */
    public static function normalize(?string $text): string
    {
        return Str::lower(Str::ascii(trim(strip_tags(html_entity_decode((string) $text)))));
    }

    /**
     * @template TModel of Model&Translatable
     *
     * @param  Collection<int, TModel>  $records
     * @param  array<int, string>  $attributes  translatable attributes searched in every locale
     * @param  callable(TModel): array{0: string|null, 1: string, 2: string|null}  $present
     * @param  (callable(TModel): string)|null  $extra  plain (non-translatable) text also searched
     * @return Collection<int, array{title: string, url: string, excerpt: string|null}>
     */
    private function match(Collection $records, array $attributes, string $needle, callable $present, ?callable $extra = null): Collection
    {
        $results = collect();

        foreach ($records as $record) {
            $haystack = $extra ? $extra($record) : '';

            foreach ($attributes as $attribute) {
                $haystack .= ' '.implode(' ', array_filter((array) $record->getAttribute($attribute), 'is_string'));
            }

            if (! str_contains(self::normalize($haystack), $needle)) {
                continue;
            }

            [$title, $url, $excerpt] = $present($record);

            $results->push([
                'title' => (string) $title,
                'url' => $url,
                'excerpt' => filled($excerpt) ? Str::limit(trim(strip_tags((string) $excerpt)), 160) : null,
            ]);

            if ($results->count() >= self::PER_GROUP) {
                break;
            }
        }

        return $results;
    }

    /**
     * @return Collection<int, Saint>
     */
    private function visibleSaints(): Collection
    {
        $saints = Saint::query()->published()->ordered()->with('topics:id')->get();

        return $this->unlocksEverything ? $saints : $saints->filter(fn (Saint $s): bool => $s->isUnlockedFor($this->readTopicIds))->values();
    }
}
