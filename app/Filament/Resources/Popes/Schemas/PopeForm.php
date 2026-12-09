<?php

namespace App\Filament\Resources\Popes\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PopeForm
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
                        TextInput::make('birth_name')
                            ->label(__('admin.popes.birth_name'))
                            ->maxLength(255),
                        TextInput::make('start_year')
                            ->label(__('admin.popes.start_year'))
                            ->numeric()
                            ->required(),
                        TextInput::make('end_year')
                            ->label(__('admin.popes.end_year'))
                            ->numeric(),
                        FileUpload::make('portrait_path')
                            ->label(__('admin.fields.portrait'))
                            ->image()
                            ->disk('public')
                            ->directory('popes')
                            ->columnSpan(3),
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
                    RichEditor::make("biography.{$locale}")
                        ->label(__('admin.popes.biography')),
                ]),
            ]);
    }
}
