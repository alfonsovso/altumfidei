<?php

namespace App\Support;

use App\Models\GlossaryTerm;
use App\Models\KnowledgeNode;
use App\Models\Question;
use App\Models\Reflection;
use App\Models\User;

/**
 * Everything on the site that cites a paragraph of the Catechism, keyed by paragraph number.
 *
 * Knowledge nodes are read from their free-text reference ("CIC 27", "CCC 1700-1715");
 * reflections, questions and glossary terms from their catechism_refs column.
 */
class CatechismIndex
{
    /** @var array<int, array<int, array{kind: string, title: string, url: string}>>|null */
    private ?array $map = null;

    public function __construct(private ?User $user = null) {}

    /**
     * @return array<int, array<int, array{kind: string, title: string, url: string}>>
     */
    public function all(): array
    {
        if ($this->map !== null) {
            return $this->map;
        }

        $map = [];
        $add = function (array $numbers, string $kind, string $title, string $url) use (&$map): void {
            foreach ($numbers as $number) {
                $map[$number][] = ['kind' => $kind, 'title' => $title, 'url' => $url];
            }
        };

        KnowledgeNode::query()->whereNotNull('reference')->get()->each(function (KnowledgeNode $node) use ($add): void {
            if (preg_match('/\b(CIC|CCC|Catecismo|Catechism)\b/iu', (string) $node->reference)) {
                $add(CatechismParagraphs::parse(preg_replace('/^\D*/u', '', (string) $node->reference)), $node->type->getLabel(), $node->label(), route('nodes.show', $node));
            }
        });

        Reflection::query()->visibleTo($this->user)->whereNotNull('catechism_refs')->get()->each(
            fn (Reflection $r) => $add($r->catechismNumbers(), ui('journal.label'), $r->label(), route('journal.show', $r)),
        );

        Question::query()->published()->whereNotNull('catechism_refs')->get()->each(
            fn (Question $q) => $add($q->catechismNumbers(), ui('questions.label'), $q->label(), route('questions.index').'#'.$q->slug),
        );

        GlossaryTerm::query()->whereNotNull('catechism_refs')->get()->each(
            fn (GlossaryTerm $t) => $add($t->catechismNumbers(), ui('glossary.label'), $t->label(), route('glossary.index').'#'.$t->slug),
        );

        ksort($map);

        return $this->map = $map;
    }

    /**
     * @return array<int, array{kind: string, title: string, url: string}>
     */
    public function for(int $number): array
    {
        return $this->all()[$number] ?? [];
    }

    /**
     * Referenced paragraphs grouped by part, with the coverage of each part.
     *
     * @return array<string, array{range: array{0: int, 1: int}, numbers: array<int, int>, coverage: float}>
     */
    public function byPart(): array
    {
        $parts = [];

        foreach (CatechismParagraphs::parts() as $part => $range) {
            $numbers = array_values(array_filter(array_keys($this->all()), fn (int $n): bool => $n >= $range[0] && $n <= $range[1]));
            $size = $range[1] - $range[0] + 1;

            $parts[$part] = [
                'range' => $range,
                'numbers' => $numbers,
                'coverage' => round(count($numbers) / $size * 100, 1),
            ];
        }

        return $parts;
    }
}
