<?php

namespace App\Filament\Resources\Questions\Schemas;

use App\Enums\Authority;
use App\Filament\Support\CatechismRefsInput;
use App\Filament\Support\Translatable;
use App\Models\Topic;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuestionForm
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
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(true),
                        Select::make('authority')
                            ->label(__('admin.fields.authority'))
                            ->helperText(__('admin.fields.authority_help'))
                            ->options(Authority::class)
                            ->default(Authority::Teaching)
                            ->required(),
                        Select::make('user_id')
                            ->label(__('admin.questions.asker'))
                            ->helperText(__('admin.questions.asker_help'))
                            ->relationship('asker', 'name')
                            ->searchable(),
                        CatechismRefsInput::make()
                            ->columnSpan(2),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    Textarea::make("question.{$locale}")
                        ->label(__('admin.fields.question'))
                        ->required($primary)
                        ->rows(2)
                        ->maxLength(4000),
                    RichEditor::make("answer.{$locale}")
                        ->label(__('admin.fields.answer')),
                ]),
            ]);
    }
}
