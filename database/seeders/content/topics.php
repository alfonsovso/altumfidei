<?php

/*
 * Text of every topic of the path: summary, content (HTML) and bibliography.
 * Long texts are written in Spanish, the primary language; the site falls back to them in English.
 */

$src = fn (string $title, ?string $author, ?string $url, string $es, string $en): array => [
    'title' => $title,
    'author' => $author,
    'url' => $url,
    'note' => ['es' => $es, 'en' => $en],
];

$cic = 'https://www.vatican.va/archive/catechism_sp/index_sp.html';
$compendio = 'https://www.vatican.va/archive/compendium_ccc/documents/archive_2005_compendium-ccc_sp.html';
$council = 'https://www.vatican.va/archive/hist_councils/ii_vatican_council/documents/';
$jp2 = 'https://www.vatican.va/content/john-paul-ii/es/';
$b16 = 'https://www.vatican.va/content/benedict-xvi/es/';
$fra = 'https://www.vatican.va/content/francesco/es/';

return array_merge(
    require __DIR__.'/topics-1.php',
    require __DIR__.'/topics-2.php',
    require __DIR__.'/topics-3.php',
);
