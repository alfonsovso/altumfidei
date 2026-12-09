<?php

namespace App\Filament\Resources\Comments\Schemas;

use App\Enums\CommentKind;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Reflection;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\MorphToSelect\Type;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        MorphToSelect::make('commentable')
                            ->label(__('admin.comments.target'))
                            ->types([
                                Type::make(Reflection::class)
                                    ->label(__('admin.reflections.singular'))
                                    ->titleAttribute('slug')
                                    ->getOptionLabelFromRecordUsing(fn (Reflection $record): string => $record->label()),
                                Type::make(Question::class)
                                    ->label(__('admin.questions.singular'))
                                    ->titleAttribute('slug')
                                    ->getOptionLabelFromRecordUsing(fn (Question $record): string => $record->label()),
                                Type::make(Lesson::class)
                                    ->label(__('admin.lessons.singular'))
                                    ->titleAttribute('slug')
                                    ->getOptionLabelFromRecordUsing(fn (Lesson $record): string => $record->label()),
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        Select::make('user_id')
                            ->label(__('admin.fields.user'))
                            ->relationship('user', 'name')
                            ->searchable()
                            ->required(),
                        Select::make('kind')
                            ->label(__('admin.fields.kind'))
                            ->options(CommentKind::class)
                            ->default(CommentKind::Comment)
                            ->required(),
                        TextInput::make('source')
                            ->label(__('admin.comments.source'))
                            ->maxLength(500),
                        Toggle::make('is_approved')
                            ->label(__('admin.fields.is_approved'))
                            ->inline(false),
                        Toggle::make('is_accepted')
                            ->label(__('admin.comments.accepted'))
                            ->helperText(__('admin.comments.accepted_help'))
                            ->inline(false),
                        Textarea::make('body')
                            ->label(__('admin.fields.body'))
                            ->required()
                            ->maxLength(2000)
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
