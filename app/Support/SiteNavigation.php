<?php

namespace App\Support;

/**
 * The map of the public site: five sections, each with its pages.
 * One source for the header menus, the section bar, the mobile tab bar and the footer.
 */
class SiteNavigation
{
    /**
     * @return list<array{key: string, route: string, label: string, body: string, active: bool, links: list<array{route: string, label: string, active: bool}>}>
     */
    public static function sections(): array
    {
        $sections = [
            [
                'key' => 'school',
                'route' => 'school.index',
                'label' => ui('nav.school'),
                'body' => ui('home.doors.school.body'),
                'patterns' => ['school.*', 'stages.*', 'topics.*', 'saints.*', 'graph.*', 'nodes.*'],
                'links' => [
                    ['stages.index', ui('nav.route'), ['stages.*', 'topics.*', 'nodes.*']],
                    ['school.churches', ui('school.doors.churches.title'), ['school.churches']],
                    ['school.popes', ui('school.doors.popes.title'), ['school.popes', 'school.pope', 'school.document']],
                    ['saints.index', ui('nav.saints'), ['saints.*']],
                    ['graph.index', ui('nav.graph'), ['graph.*']],
                ],
            ],
            [
                'key' => 'journal',
                'route' => 'journal.index',
                'label' => ui('nav.journal'),
                'body' => ui('home.doors.journal.body'),
                'patterns' => ['journal.*', 'about'],
                'links' => [
                    ['about', ui('nav.about'), ['about']],
                ],
            ],
            [
                'key' => 'community',
                'route' => 'community.index',
                'label' => ui('nav.community'),
                'body' => ui('home.doors.community.body'),
                'patterns' => ['community.*', 'questions.*'],
                'links' => [
                    ['questions.index', ui('questions.title'), ['questions.*']],
                    ['community.guidelines', ui('community.guidelines.title'), ['community.guidelines']],
                ],
            ],
            [
                'key' => 'prayer',
                'route' => 'prayer.index',
                'label' => ui('nav.prayer'),
                'body' => ui('home.doors.prayer.body'),
                'patterns' => ['prayer.*', 'prayers.*', 'examination.*', 'notes.*'],
                'links' => array_values(array_filter([
                    ['prayer.rosary', ui('prayer.rosary.title'), ['prayer.rosary']],
                    ['prayer.mass', ui('prayer.mass.title'), ['prayer.mass']],
                    ['prayer.cross', ui('prayer.cross.title'), ['prayer.cross']],
                    ['prayer.lectio', ui('prayer.lectio.title'), ['prayer.lectio']],
                    ['prayer.discernment', ui('prayer.discernment.title'), ['prayer.discernment']],
                    ['prayers.index', ui('prayers.title'), ['prayers.*']],
                    ['examination.index', ui('examination.title'), ['examination.*']],
                    SiteSettings::prayerWallEnabled() ? ['prayer.intentions', ui('prayer.intentions.title'), ['prayer.intentions*']] : null,
                    ['notes.index', ui('notes.title'), ['notes.*']],
                ])),
            ],
            [
                'key' => 'library',
                'route' => 'library.index',
                'label' => ui('nav.library'),
                'body' => ui('home.doors.library.body'),
                'patterns' => ['library.*', 'glossary.*', 'resources.*', 'calendar.*', 'catechism.*'],
                'links' => [
                    ['catechism.index', ui('nav.catechism'), ['catechism.*']],
                    ['calendar.index', ui('nav.calendar'), ['calendar.*']],
                    ['glossary.index', ui('glossary.title'), ['glossary.*']],
                    ['resources.index', ui('resources.title'), ['resources.*']],
                ],
            ],
        ];

        return array_map(fn (array $section): array => [
            'key' => $section['key'],
            'route' => $section['route'],
            'label' => $section['label'],
            'body' => $section['body'],
            'active' => request()->routeIs(...$section['patterns']),
            'overview' => request()->routeIs($section['route']),
            'links' => array_map(fn (array $link): array => [
                'route' => $link[0],
                'label' => $link[1],
                'active' => request()->routeIs(...$link[2]),
            ], $section['links']),
        ], $sections);
    }

    /**
     * The section the current page belongs to, if any.
     *
     * @param  list<array<string, mixed>>  $sections
     * @return array<string, mixed>|null
     */
    public static function current(array $sections): ?array
    {
        foreach ($sections as $section) {
            if ($section['active']) {
                return $section;
            }
        }

        return null;
    }
}
