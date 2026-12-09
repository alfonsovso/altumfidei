<?php

namespace App\Filament\Resources\ChurchEntities\Schemas;

use App\Enums\ChurchCategory;
use App\Enums\RiteFamily;
use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ChurchEntityForm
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
                            ->options(ChurchCategory::class)
                            ->default(ChurchCategory::Church)
                            ->required()
                            ->live(),
                        Select::make('tradition')
                            ->label(__('admin.churches.tradition'))
                            ->options(RiteFamily::class)
                            ->visible(fn (Get $get): bool => in_array($get('category'), [ChurchCategory::Church, ChurchCategory::Church->value], true)),
                        TextInput::make('founded')
                            ->label(__('admin.churches.founded'))
                            ->maxLength(50),
                        TextInput::make('url')
                            ->label(__('admin.fields.url'))
                            ->url()
                            ->maxLength(500)
                            ->columnSpan(2),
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
                    TextInput::make("name.{$locale}")
                        ->label(__('admin.fields.name'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("summary.{$locale}")
                        ->label(__('admin.fields.summary'))
                        ->rows(2),
                    Textarea::make("description.{$locale}")
                        ->label(__('admin.fields.description'))
                        ->rows(5),
                ]),
            ]);
    }
}
