<?php

namespace App\Filament\Resources\ConscienceQuestions\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ConscienceQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('commandment')
                            ->label(__('admin.fields.commandment'))
                            ->options(fn (): array => collect(range(1, 10))->mapWithKeys(
                                fn (int $n): array => [$n => roman($n).'. '.ui('examination.commandments.'.$n)],
                            )->all())
                            ->required(),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    Textarea::make("question.{$locale}")
                        ->label(__('admin.fields.question'))
                        ->required($primary)
                        ->rows(2),
                ]),
            ]);
    }
}
