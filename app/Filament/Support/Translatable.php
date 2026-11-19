<?php

namespace App\Filament\Support;

use App\Models\Contracts\Translatable as TranslatableModel;
use App\Support\Locales;
use Closure;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

/**
 * Builds Filament fields for JSON translatable attributes ({"es": "...", "en": "..."}).
 */
class Translatable
{
    /**
     * One tab per supported locale. The closure receives the locale and whether it is the
     * primary (required) locale, and must return the components for that tab.
     *
     * @param  Closure(string $locale, bool $primary): array<int, mixed>  $fields
     */
    public static function tabs(Closure $fields): Tabs
    {
        $primary = config('app.locale');

        return Tabs::make('translations')
            ->columnSpanFull()
            ->tabs(array_map(
                fn (string $locale): Tab => Tab::make(Locales::labels()[$locale] ?? strtoupper($locale))
                    ->schema($fields($locale, $locale === $primary)),
                Locales::supported(),
            ));
    }

    /**
     * Table column showing the translation for the current locale, searchable in all locales.
     */
    public static function column(string $attribute): TextColumn
    {
        return TextColumn::make($attribute)
            ->getStateUsing(fn (TranslatableModel $record): ?string => $record->translate($attribute))
            ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereTranslationLike($attribute, $search));
    }
}
