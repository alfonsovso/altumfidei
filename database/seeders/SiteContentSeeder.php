<?php

namespace Database\Seeders;

use App\Models\SiteSection;
use App\Models\UiText;
use App\Support\Locales;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/**
 * Editable website content. Idempotent: creates missing records and refreshes the
 * defaults of records never edited in Filament; edited texts are never overwritten.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->sections() as $position => $section) {
            $this->upsertDefault(SiteSection::withTrashed()->firstWhere('key', $section['key']), SiteSection::class, [...$section, 'position' => $position + 1, 'is_active' => true]);
        }

        $this->syncUiTexts();
    }

    /**
     * @param  class-string<SiteSection|UiText>  $model
     * @param  array<string, mixed>  $attributes
     */
    private function upsertDefault(SiteSection|UiText|null $record, string $model, array $attributes): void
    {
        if ($record === null) {
            $model::query()->create($attributes);

            return;
        }

        // Untouched since it was seeded: safe to refresh with the current defaults.
        if ($record->updated_at?->equalTo($record->created_at)) {
            $record->fill($attributes);
            $record->timestamps = false;
            $record->save();
        }
    }

    /**
     * Copies every key from lang/{locale}/site.php into ui_texts so it can be edited.
     */
    public function syncUiTexts(): void
    {
        $values = [];

        foreach (Locales::supported() as $locale) {
            $strings = Arr::dot(require lang_path("{$locale}/site.php"));

            foreach ($strings as $key => $value) {
                $values[$key][$locale] = $value;
            }
        }

        foreach ($values as $key => $translations) {
            $this->upsertDefault(UiText::withTrashed()->firstWhere('key', $key), UiText::class, [
                'key' => $key,
                'group' => strtok($key, '.'),
                'value' => $translations,
            ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sections(): array
    {
        return [
            [
                'key' => 'home.hero',
                'page' => 'home',
                'eyebrow' => ['es' => 'Mi diario de fe', 'en' => 'My journal of faith'],
                'title' => ['es' => 'Duc in altum', 'en' => 'Duc in altum'],
                'subtitle' => ['es' => 'Rema mar adentro', 'en' => 'Put out into the deep'],
                'body' => ['es' => 'Aquí comparto, tema por tema, lo que voy investigando sobre la fe católica: de dónde tomo cada dato, las fuentes, los milagros, los santos, los testimonios y las palabras de los Papas.', 'en' => 'Here I share, topic by topic, what I research about the Catholic faith: where every fact comes from, the sources, the miracles, the saints, the testimonies and the words of the Popes.'],
                'cta_label' => ['es' => 'Empezar a leer', 'en' => 'Start reading'],
                'cta_url' => '/ruta',
            ],
            [
                'key' => 'home.intro',
                'page' => 'home',
                'eyebrow' => ['es' => 'Cómo lo organizo', 'en' => 'How I organise it'],
                'title' => ['es' => 'Un diario de investigación, todo conectado', 'en' => 'A research journal, all connected'],
                'body' => ['es' => 'No es un curso: es mi cuaderno personal. Cada tema enlaza versículos, el Catecismo, documentos de la Iglesia y santos, y cita siempre sus fuentes, para que se vea cómo cada verdad ilumina a las demás.', 'en' => 'It is not a course: it is my personal notebook. Each topic links verses, the Catechism, Church documents and saints, and always cites its sources, so you can see how each truth sheds light on the others.'],
            ],
            [
                'key' => 'home.route',
                'page' => 'home',
                'eyebrow' => ['es' => 'Por temas', 'en' => 'By topic'],
                'title' => ['es' => 'Mis temas', 'en' => 'My topics'],
                'subtitle' => ['es' => 'De las primeras preguntas a la vida y la misión', 'en' => 'From the first questions to life and mission'],
                'cta_label' => ['es' => 'Ver todos los temas', 'en' => 'View all topics'],
                'cta_url' => '/ruta',
            ],
            [
                'key' => 'home.quote',
                'page' => 'home',
                'title' => ['es' => 'San Agustín, Confesiones I, 1', 'en' => 'Saint Augustine, Confessions I, 1'],
                'body' => ['es' => 'Nos hiciste, Señor, para ti, y nuestro corazón está inquieto hasta que descanse en ti', 'en' => 'You have made us for yourself, O Lord, and our heart is restless until it rests in you'],
            ],
            [
                'key' => 'home.graph',
                'page' => 'home',
                'eyebrow' => ['es' => 'El mapa de mis notas', 'en' => 'The map of my notes'],
                'title' => ['es' => 'Todo está conectado', 'en' => 'Everything is connected'],
                'body' => ['es' => 'Mira cómo un versículo ilumina un artículo del Catecismo, cómo un santo encarna una virtud y cómo un milagro o un testimonio confirman lo que la Iglesia enseña.', 'en' => 'See how a verse illuminates an article of the Catechism, how a saint embodies a virtue and how a miracle or a testimony confirms what the Church teaches.'],
                'cta_label' => ['es' => 'Explorar el grafo', 'en' => 'Explore the graph'],
                'cta_url' => '/grafo',
            ],
            [
                'key' => 'home.cta',
                'page' => 'home',
                'eyebrow' => ['es' => 'Galería de santos', 'en' => 'Saints gallery'],
                'title' => ['es' => 'Descubre a los santos', 'en' => 'Discover the saints'],
                'body' => ['es' => 'Cada tema que lees revela a un santo: su biografía, sus imágenes y sus palabras. Crea tu cuenta para guardar los que vas descubriendo.', 'en' => 'Every topic you read reveals a saint: their biography, images and words. Create an account to keep the ones you discover.'],
                'cta_label' => ['es' => 'Ver la galería', 'en' => 'View the gallery'],
                'cta_url' => '/santos',
            ],
            [
                'key' => 'route.header',
                'page' => 'route',
                'eyebrow' => ['es' => 'Siete etapas', 'en' => 'Seven stages'],
                'title' => ['es' => 'Mis temas de fe', 'en' => 'My topics of faith'],
                'subtitle' => ['es' => 'Lo que voy investigando, ordenado de las primeras preguntas a la misión', 'en' => 'What I research, ordered from the first questions to mission'],
            ],
            [
                'key' => 'saints.header',
                'page' => 'saints',
                'eyebrow' => ['es' => 'Galería', 'en' => 'Gallery'],
                'title' => ['es' => 'Los santos', 'en' => 'The saints'],
                'subtitle' => ['es' => 'Se revelan a medida que lees los temas', 'en' => 'They are revealed as you read the topics'],
            ],
            [
                'key' => 'graph.header',
                'page' => 'graph',
                'eyebrow' => ['es' => 'Esquemas y conexiones', 'en' => 'Schemes and connections'],
                'title' => ['es' => 'El grafo de la fe', 'en' => 'The graph of faith'],
                'subtitle' => ['es' => 'Temas, versículos, documentos, milagros y santos en una sola red', 'en' => 'Topics, verses, documents, miracles and saints in a single network'],
            ],
            [
                'key' => 'layout.footer',
                'page' => 'layout',
                'title' => ['es' => 'Duc in altum', 'en' => 'Duc in altum'],
                'body' => ['es' => 'Mi diario personal de todo lo relacionado con la fe católica: investigaciones, fuentes, santos, milagros y testimonios.', 'en' => 'My personal journal of everything related to the Catholic faith: research, sources, saints, miracles and testimonies.'],
            ],
        ];
    }
}
