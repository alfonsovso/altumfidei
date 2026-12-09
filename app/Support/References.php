<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Turns the source references of the devotions ("IGMR 47-48 · Catecismo, 1348", "Lc 1,26-38")
 * into links to the documents themselves: the Catechism inside the site, the General Instruction
 * of the Roman Missal, the Council, papal documents and the Code of Canon Law on vatican.va, and
 * Scripture in a Catholic edition (La Palabra Hispanoamérica / NRSV Catholic Edition).
 * Parts that name no linkable source stay plain text.
 */
class References
{
    private const VATICAN = 'https://www.vatican.va';

    /** Documents on vatican.va, by the name used in the references: [es, en]. */
    private const DOCUMENTS = [
        'IGMR' => ['/roman_curia/congregations/ccdds/documents/rc_con_ccdds_doc_20030317_ordinamento-messale_sp.html', '/roman_curia/congregations/ccdds/documents/rc_con_ccdds_doc_20030317_ordinamento-messale_en.html'],
        'GIRM' => ['/roman_curia/congregations/ccdds/documents/rc_con_ccdds_doc_20030317_ordinamento-messale_sp.html', '/roman_curia/congregations/ccdds/documents/rc_con_ccdds_doc_20030317_ordinamento-messale_en.html'],
        'Sacrosanctum Concilium' => ['/archive/hist_councils/ii_vatican_council/documents/vat-ii_const_19631204_sacrosanctum-concilium_sp.html', '/archive/hist_councils/ii_vatican_council/documents/vat-ii_const_19631204_sacrosanctum-concilium_en.html'],
        'Lumen gentium' => ['/archive/hist_councils/ii_vatican_council/documents/vat-ii_const_19641121_lumen-gentium_sp.html', '/archive/hist_councils/ii_vatican_council/documents/vat-ii_const_19641121_lumen-gentium_en.html'],
        'Rosarium Virginis Mariae' => ['/content/john-paul-ii/es/apost_letters/2002/documents/hf_jp-ii_apl_20021016_rosarium-virginis-mariae.html', '/content/john-paul-ii/en/apost_letters/2002/documents/hf_jp-ii_apl_20021016_rosarium-virginis-mariae.html'],
        'Marialis cultus' => ['/content/paul-vi/es/apost_exhortations/documents/hf_p-vi_exh_19740202_marialis-cultus.html', '/content/paul-vi/en/apost_exhortations/documents/hf_p-vi_exh_19740202_marialis-cultus.html'],
        'CIC c.' => ['/archive/cod-iuris-canonici/cic_index_sp.html', '/archive/cod-iuris-canonici/eng/documents/cic_lib4-cann879-958_en.html'],
    ];

    /** Bible book abbreviations: [name for the Spanish search, name for the English search]. */
    private const BOOKS = [
        'Mt' => ['Mateo', 'Matthew'], 'Mc' => ['Marcos', 'Mark'], 'Mk' => ['Marcos', 'Mark'],
        'Lc' => ['Lucas', 'Luke'], 'Lk' => ['Lucas', 'Luke'], 'Jn' => ['Juan', 'John'],
        'Hch' => ['Hechos', 'Acts'], 'Acts' => ['Hechos', 'Acts'], 'Ap' => ['Apocalipsis', 'Revelation'],
        'Rev' => ['Apocalipsis', 'Revelation'], 'Rom' => ['Romanos', 'Romans'], 'Is' => ['Isaías', 'Isaiah'],
        'Sal' => ['Salmos', 'Psalms'], 'Ps' => ['Salmos', 'Psalms'], 'Gn' => ['Génesis', 'Genesis'],
        'Ex' => ['Éxodo', 'Exodus'], '1 Cor' => ['1 Corintios', '1 Corinthians'], 'Heb' => ['Hebreos', 'Hebrews'],
    ];

    /** The reference as HTML: every part that names a source becomes a link to it. */
    public static function link(?string $reference, ?string $locale = null): HtmlString
    {
        if (blank($reference)) {
            return new HtmlString('');
        }
        $en = ($locale ?? app()->getLocale()) === 'en';
        $parts = preg_split('/\s*·\s*/u', $reference);
        $html = array_map(fn (string $part) => self::part($part, $en), $parts);

        return new HtmlString(implode(' <span aria-hidden="true">·</span> ', $html));
    }

    /** A content array with `ref_html` next to every `ref` (for the scripts of the page). */
    public static function enrich(array $content, ?string $locale = null): array
    {
        foreach ($content as $key => $value) {
            if (is_array($value)) {
                $content[$key] = self::enrich($value, $locale);
            } elseif ($key === 'ref' && is_string($value)) {
                $content['ref_html'] = (string) self::link($value, $locale);
            }
        }

        return $content;
    }

    private static function part(string $part, bool $en): string
    {
        $text = e($part);

        // The Catechism, inside the site: "Catecismo, 1324-1327" → the first number.
        if (preg_match('/^(Catecismo|Catechism|CCC|CEC),?\s*(\d{1,4})/u', $part, $m)) {
            return self::anchor(route('catechism.show', (int) $m[2]), $text, false);
        }
        foreach (self::DOCUMENTS as $name => [$es, $enPath]) {
            if (str_starts_with($part, $name)) {
                return self::anchor(self::VATICAN.($en ? $enPath : $es), $text);
            }
        }
        // Scripture: "Lc 1,26-38", "Lk 1:26-38", "1 Cor 11,23-26".
        if (preg_match('/^((?:\d\s)?[A-Z][a-z]{1,3})\s+(\d+)[,:]\s*([\d\-–.,\s]+)$/u', $part, $m) && isset(self::BOOKS[$m[1]])) {
            $book = self::BOOKS[$m[1]][$en ? 1 : 0];
            $verses = str_replace([',', '–', ' '], [':', '-', ''], trim($m[3]));
            $query = rawurlencode($book.' '.$m[2].':'.$verses);

            return self::anchor('https://www.biblegateway.com/passage/?search='.$query.'&version='.($en ? 'NRSVCE' : 'BLPH'), $text);
        }

        return $text;
    }

    private static function anchor(string $url, string $text, bool $external = true): string
    {
        $attributes = $external ? ' target="_blank" rel="noopener noreferrer"' : '';

        return '<a href="'.e($url).'"'.$attributes.' class="ref-link">'.$text.'</a>';
    }
}
