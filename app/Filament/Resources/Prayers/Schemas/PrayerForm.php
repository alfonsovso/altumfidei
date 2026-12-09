<?php

namespace App\Filament\Resources\Prayers\Schemas;

use App\Enums\PrayerCategory;
use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PrayerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('category')
                            ->label(__('admin.fields.category'))
                            ->options(PrayerCategory::class)
                            ->default(PrayerCategory::Daily)
                            ->required(),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(true),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("text.{$locale}")
                        ->label(__('admin.fields.text'))
                        ->required($primary)
                        ->rows(10),
                    Textarea::make("note.{$locale}")
                        ->label(__('admin.fields.note'))
                        ->rows(2),
                ]),
                Section::make(__('admin.fields.latin_text'))
                    ->description(__('admin.prayers.latin_help'))
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Textarea::make('latin_text')
                            ->hiddenLabel()
                            ->rows(10),
                    ]),
            ]);
    }
}
