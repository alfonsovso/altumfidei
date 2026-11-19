<?php

namespace App\Filament\Resources\UiTexts\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UiTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('key')
                            ->label(__('admin.fields.key'))
                            ->helperText(__('admin.ui_texts.key_help'))
                            ->required()
                            ->regex('/^[a-z0-9_.-]+$/')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('group')
                            ->label(__('admin.fields.group'))
                            ->required()
                            ->maxLength(64),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    Textarea::make("value.{$locale}")
                        ->label(__('admin.fields.value'))
                        ->required($primary)
                        ->rows(3),
                ]),
            ]);
    }
}
