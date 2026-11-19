<?php

namespace App\Filament\Resources\Topics\Schemas;

use App\Filament\Support\Translatable;
use App\Models\KnowledgeNode;
use App\Models\Saint;
use App\Models\Stage;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('stage_id')
                            ->label(__('admin.stages.singular'))
                            ->options(fn (): array => Stage::query()->ordered()->get()->mapWithKeys(
                                fn (Stage $stage): array => [$stage->id => $stage->translate('title')],
                            )->all())
                            ->default(fn (): ?int => request()->integer('stage') ?: null)
                            ->required()
                            ->searchable(),
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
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
                    Textarea::make("summary.{$locale}")
                        ->label(__('admin.fields.summary'))
                        ->rows(3),
                    RichEditor::make("content.{$locale}")
                        ->label(__('admin.fields.content')),
                ]),
                Section::make(__('admin.fields.sources'))
                    ->description(__('admin.topics.sources_help'))
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('sources')
                            ->hiddenLabel()
                            ->addActionLabel(__('admin.topics.add_source'))
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->collapsible()
                            ->reorderable()
                            ->columns(2)
                            ->default([])
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('admin.fields.source_title'))
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('author')
                                    ->label(__('admin.fields.source_author'))
                                    ->maxLength(255),
                                TextInput::make('url')
                                    ->label(__('admin.fields.url'))
                                    ->url()
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                                TextInput::make('note.es')
                                    ->label(__('admin.fields.source_note').' (ES)')
                                    ->maxLength(500),
                                TextInput::make('note.en')
                                    ->label(__('admin.fields.source_note').' (EN)')
                                    ->maxLength(500),
                            ]),
                    ]),
                Section::make(__('admin.saints.plural'))
                    ->description(__('admin.topics.saints_help'))
                    ->columnSpanFull()
                    ->schema([
                        Select::make('saints')
                            ->hiddenLabel()
                            ->relationship('saints', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Saint $record): string => $record->label())
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ]),
                Section::make(__('admin.nodes.plural'))
                    ->description(__('admin.topics.nodes_help'))
                    ->columnSpanFull()
                    ->schema([
                        Select::make('nodes')
                            ->hiddenLabel()
                            ->relationship('nodes', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (KnowledgeNode $record): string => $record->type->getLabel().' · '.$record->label())
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ]),
            ]);
    }
}
