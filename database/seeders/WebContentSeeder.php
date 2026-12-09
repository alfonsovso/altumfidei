<?php

namespace Database\Seeders;

use App\Enums\ChurchCategory;
use App\Models\ChurchEntity;
use App\Models\ConscienceQuestion;
use App\Models\GlossaryTerm;
use App\Models\KnowledgeNode;
use App\Models\LearningResource;
use App\Models\NodeConnection;
use App\Models\PapalDocument;
use App\Models\Pope;
use App\Models\Prayer;
use App\Models\Question;
use App\Models\Saint;
use App\Models\Stage;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Public reference content gathered from the Catechism, the Holy See (vatican.va) and other
 * reliable sources: topic texts and bibliographies, knowledge graph, saints, prayers, glossary,
 * questions, resources, churches, popes and their documents.
 *
 * It never touches the author's own material (journal, milestones, personal notes, intentions,
 * comments). Idempotent: new records are matched by slug, and existing records only get the
 * fields that are still empty, so anything written in Filament is never overwritten.
 *
 * The data lives in database/seeders/content/*.php.
 */
class WebContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->stages();
        $this->topics();
        $this->nodes();
        $this->saints();
        $this->prayers();
        $this->glossary();
        $this->questions();
        $this->resources();
        $this->examination();
        $this->churches();
        $this->popes();
    }

    /**
     * @return array<mixed>
     */
    private function data(string $file): array
    {
        return require __DIR__.'/content/'.$file.'.php';
    }

    /**
     * Assigns only the attributes that are still blank on the model.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function fillBlank(Model $model, array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if ($value === null) {
                continue;
            }

            $current = $model->getAttribute($key);

            if (is_array($value) && is_array($current) && ! array_is_list($value)) {
                // Translatable attribute: add only the missing locales.
                $missing = array_filter($value, fn ($text, $locale) => blank($current[$locale] ?? null), ARRAY_FILTER_USE_BOTH);

                if ($missing !== []) {
                    $model->setAttribute($key, $missing);
                }

                continue;
            }

            if (blank($current)) {
                $model->setAttribute($key, $value);
            }
        }

        if ($model->isDirty()) {
            $model->save();
        }
    }

    private function stages(): void
    {
        foreach ($this->data('stages') as $slug => $description) {
            $stage = Stage::withTrashed()->where('slug', $slug)->first();

            if ($stage) {
                $this->fillBlank($stage, ['description' => $description]);
            }
        }
    }

    private function topics(): void
    {
        foreach ($this->data('topics') as $slug => $data) {
            $topic = Topic::withTrashed()->where('slug', $slug)->first();

            if ($topic) {
                $this->fillBlank($topic, $data);
            }
        }
    }

    private function nodes(): void
    {
        ['nodes' => $nodes, 'connections' => $connections] = $this->data('nodes');

        foreach ($nodes as [$slug, $type, $reference, $title, $description, $topics, $url]) {
            $node = KnowledgeNode::withTrashed()->firstOrCreate(['slug' => $slug], [
                'type' => $type,
                'reference' => $reference,
                'title' => $title,
                'description' => $description,
                'url' => $url,
            ]);

            $this->fillBlank($node, ['url' => $url]);
            $node->topics()->syncWithoutDetaching(Topic::query()->whereIn('slug', $topics)->pluck('id'));
        }

        $ids = KnowledgeNode::query()->pluck('id', 'slug');

        foreach ($connections as [$source, $target, $relation]) {
            if (! $ids->has($source) || ! $ids->has($target)) {
                continue;
            }

            NodeConnection::withTrashed()->firstOrCreate(
                ['source_id' => $ids->get($source), 'target_id' => $ids->get($target)],
                ['relation' => $relation],
            );
        }
    }

    private function saints(): void
    {
        $position = (int) Saint::withTrashed()->max('position');

        foreach ($this->data('saints') as $data) {
            $topics = $data['topics'];
            unset($data['topics']);

            $saint = Saint::withTrashed()->where('slug', $data['slug'])->first();

            if ($saint) {
                $this->fillBlank($saint, $data);
            } else {
                $saint = Saint::query()->create([...$data, 'position' => ++$position, 'is_published' => true]);
            }

            $saint->topics()->syncWithoutDetaching(Topic::query()->whereIn('slug', $topics)->pluck('id'));
        }
    }

    private function prayers(): void
    {
        $position = (int) Prayer::withTrashed()->max('position');

        foreach ($this->data('prayers') as $data) {
            $prayer = Prayer::withTrashed()->where('slug', $data['slug'])->first();

            if ($prayer) {
                $this->fillBlank($prayer, $data);
            } else {
                Prayer::query()->create([...$data, 'position' => ++$position, 'is_published' => true]);
            }
        }
    }

    private function glossary(): void
    {
        foreach ($this->data('glossary') as [$slug, $es, $en, $defEs, $defEn, $refs]) {
            GlossaryTerm::withTrashed()->firstOrCreate(['slug' => $slug], [
                'term' => ['es' => $es, 'en' => $en],
                'definition' => ['es' => $defEs, 'en' => $defEn],
                'catechism_refs' => $refs,
            ]);
        }
    }

    private function questions(): void
    {
        $position = (int) Question::withTrashed()->max('position');

        foreach ($this->data('questions') as $data) {
            $topic = $data['topic'] ?? null;
            unset($data['topic']);

            $question = Question::withTrashed()->where('slug', $data['slug'])->first();

            if ($question) {
                continue;
            }

            Question::query()->create([
                ...$data,
                'topic_id' => $topic ? Topic::query()->where('slug', $topic)->value('id') : null,
                'authority' => 'teaching',
                'position' => ++$position,
                'is_published' => true,
            ]);
        }
    }

    private function resources(): void
    {
        $position = (int) LearningResource::withTrashed()->max('position');

        foreach ($this->data('resources') as [$kind, $title, $author, $url, $description]) {
            $existing = LearningResource::withTrashed()->where('title->es', $title['es'])->first();

            if ($existing) {
                $this->fillBlank($existing, ['author' => $author, 'url' => $url]);

                continue;
            }

            LearningResource::query()->create([
                'kind' => $kind,
                'title' => $title,
                'author' => $author,
                'url' => $url,
                'description' => $description,
                'position' => ++$position,
                'is_published' => true,
            ]);
        }
    }

    private function examination(): void
    {
        foreach ($this->data('examination') as $commandment => $items) {
            $position = (int) ConscienceQuestion::withTrashed()->where('commandment', $commandment)->max('position');

            foreach ($items as [$es, $en]) {
                if (ConscienceQuestion::withTrashed()->where('question->es', $es)->exists()) {
                    continue;
                }

                ConscienceQuestion::query()->create([
                    'commandment' => $commandment,
                    'question' => ['es' => $es, 'en' => $en],
                    'position' => ++$position,
                ]);
            }
        }
    }

    private function churches(): void
    {
        ['details' => $details, 'new' => $new] = $this->data('churches');

        foreach ($new as $data) {
            ChurchEntity::withTrashed()->firstOrCreate(['slug' => $data['slug']], [
                ...$data,
                'category' => ChurchCategory::from($data['category']),
                'is_published' => true,
            ]);
        }

        foreach ($details as $slug => [$description, $url]) {
            $entity = ChurchEntity::withTrashed()->where('slug', $slug)->first();

            if ($entity) {
                $this->fillBlank($entity, ['description' => $description, 'url' => $url]);
            }
        }
    }

    private function popes(): void
    {
        ['popes' => $popes, 'documents' => $documents] = $this->data('popes');

        foreach ($popes as $slug => $data) {
            $pope = Pope::withTrashed()->where('slug', $slug)->first();

            if ($pope) {
                $this->fillBlank($pope, ['biography' => $data['biography']]);
            } else {
                Pope::query()->create([...$data, 'slug' => $slug, 'is_published' => true]);
            }
        }

        foreach ($documents as $slug => $data) {
            $pope = Pope::withTrashed()->where('slug', $data['pope'])->first();
            unset($data['pope']);

            if (! $pope) {
                continue;
            }

            $document = PapalDocument::withTrashed()->where('slug', $slug)->first();

            if ($document) {
                $this->fillBlank($document, ['url' => $data['url'] ?? null, 'quote' => $data['quote'] ?? null]);
            } else {
                PapalDocument::query()->create([...$data, 'slug' => $slug, 'pope_id' => $pope->id, 'is_published' => true]);
            }
        }
    }
}
