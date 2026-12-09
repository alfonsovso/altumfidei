<?php

namespace App\Filament\Resources\Lessons\Schemas;

use App\Enums\Authority;
use App\Filament\Support\CatechismRefsInput;
use App\Filament\Support\Translatable;
use App\Models\Course;
use App\Support\Locales;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('course_id')
                            ->label(__('admin.courses.singular'))
                            ->relationship('course', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Course $record): string => $record->label())
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('authority')
                            ->label(__('admin.fields.authority'))
                            ->helperText(__('admin.fields.authority_help'))
                            ->options(Authority::class)
                            ->default(Authority::Teaching)
                            ->required(),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(true),
                        CatechismRefsInput::make()
                            ->columnSpan(2),
                        TextInput::make('scripture_refs')
                            ->label(__('admin.fields.scripture_refs'))
                            ->maxLength(255),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("summary.{$locale}")
                        ->label(__('admin.fields.summary'))
                        ->rows(2),
                    RichEditor::make("content.{$locale}")
                        ->label(__('admin.fields.content')),
                ]),
                Section::make(__('admin.lessons.quiz'))
                    ->description(__('admin.lessons.quiz_help'))
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('quiz')
                            ->hiddenLabel()
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->addActionLabel(__('admin.lessons.add_question'))
                            ->schema([
                                ...self::localized('question', __('admin.fields.question')),
                                Repeater::make('options')
                                    ->label(__('admin.lessons.options'))
                                    ->minItems(2)
                                    ->defaultItems(2)
                                    ->columns(count(Locales::supported()) + 1)
                                    ->addActionLabel(__('admin.lessons.add_option'))
                                    ->schema([
                                        ...self::localized('text', __('admin.lessons.option')),
                                        Toggle::make('correct')
                                            ->label(__('admin.lessons.correct'))
                                            ->inline(false),
                                    ]),
                                ...self::localized('explanation', __('admin.lessons.explanation')),
                            ]),
                    ]),
            ]);
    }

    /**
     * One input per supported language, for the quiz JSON ({"es": "...", "en": "..."}).
     *
     * @return array<int, TextInput>
     */
    private static function localized(string $field, string $label): array
    {
        return array_map(
            fn (string $locale): TextInput => TextInput::make("{$field}.{$locale}")
                ->label($label.' · '.strtoupper($locale))
                ->required($locale === Locales::PRIMARY && $field !== 'explanation')
                ->maxLength(500),
            Locales::supported(),
        );
    }
}
