<?php

namespace App\Filament\Resources\Reflections\Schemas;

use App\Enums\Authority;
use App\Enums\DoubtStatus;
use App\Enums\ReflectionType;
use App\Filament\Support\CatechismRefsInput;
use App\Filament\Support\Translatable;
use App\Models\Milestone;
use App\Models\Reflection;
use App\Models\Topic;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ReflectionForm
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
                        Select::make('topic_id')
                            ->label(__('admin.fields.topic'))
                            ->relationship('topic', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Topic $record): string => (string) $record->translate('title'))
                            ->searchable()
                            ->preload(),
                        DateTimePicker::make('published_at')
                            ->label(__('admin.fields.published_at')),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->helperText(__('admin.reflections.publish_help'))
                            ->inline(false)
                            ->default(false),
                        Select::make('type')
                            ->label(__('admin.fields.entry_type'))
                            ->options(ReflectionType::class)
                            ->default(ReflectionType::Reflection)
                            ->required()
                            ->live(),
                        Select::make('doubt_status')
                            ->label(__('admin.fields.doubt_status'))
                            ->options(DoubtStatus::class)
                            ->default(DoubtStatus::Open)
                            ->visible(fn (Get $get): bool => self::isDoubt($get('type'))),
                        Select::make('resolution_id')
                            ->label(__('admin.fields.resolution'))
                            ->helperText(__('admin.reflections.resolution_help'))
                            ->relationship('resolution', 'slug', fn ($query, ?Reflection $record) => $query->when($record, fn ($q) => $q->whereKeyNot($record->getKey())))
                            ->getOptionLabelFromRecordUsing(fn (Reflection $record): string => $record->label())
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get): bool => self::isDoubt($get('type'))),
                        Select::make('authority')
                            ->label(__('admin.fields.authority'))
                            ->helperText(__('admin.fields.authority_help'))
                            ->options(Authority::class)
                            ->default(Authority::Opinion)
                            ->required(),
                        Select::make('milestone_id')
                            ->label(__('admin.fields.milestone'))
                            ->relationship('milestone', 'id')
                            ->getOptionLabelFromRecordUsing(fn (Milestone $record): string => trim(($record->when() ? $record->when().' · ' : '').$record->label()))
                            ->searchable()
                            ->preload(),
                        CatechismRefsInput::make()
                            ->columnSpan(2),
                        TextInput::make('scripture_refs')
                            ->label(__('admin.fields.scripture_refs'))
                            ->helperText(__('admin.reflections.scripture_help'))
                            ->maxLength(255)
                            ->columnSpan(2),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("excerpt.{$locale}")
                        ->label(__('admin.fields.excerpt'))
                        ->rows(2),
                    RichEditor::make("body.{$locale}")
                        ->label(__('admin.fields.content')),
                ]),
            ]);
    }

    private static function isDoubt(mixed $type): bool
    {
        return ($type instanceof ReflectionType ? $type : ReflectionType::tryFrom((string) $type)) === ReflectionType::Doubt;
    }
}
