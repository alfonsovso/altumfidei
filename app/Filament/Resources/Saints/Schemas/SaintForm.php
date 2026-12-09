<?php

namespace App\Filament\Resources\Saints\Schemas;

use App\Filament\Support\Translatable;
use App\Models\Topic;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SaintForm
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
                        TextInput::make('feast_day')
                            ->label(__('admin.fields.feast_day'))
                            ->placeholder(__('admin.saints.feast_placeholder'))
                            ->maxLength(255),
                        Select::make('feast_month')
                            ->label(__('admin.fields.feast_month'))
                            ->options(fn (): array => collect(range(1, 12))->mapWithKeys(
                                fn (int $month): array => [$month => ucfirst(now()->setDate(2024, $month, 1)->translatedFormat('F'))],
                            )->all())
                            ->requiredWith('feast_day_number'),
                        TextInput::make('feast_day_number')
                            ->label(__('admin.fields.feast_day_number'))
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(31)
                            ->requiredWith('feast_month'),
                        TextInput::make('lifespan')
                            ->label(__('admin.fields.lifespan'))
                            ->placeholder('354 – 430')
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->default(true),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("name.{$locale}")
                        ->label(__('admin.fields.name'))
                        ->required($primary)
                        ->maxLength(255),
                    TextInput::make("epithet.{$locale}")
                        ->label(__('admin.fields.epithet'))
                        ->placeholder(__('admin.saints.epithet_placeholder'))
                        ->maxLength(255),
                    TextInput::make("patronage.{$locale}")
                        ->label(__('admin.fields.patronage'))
                        ->maxLength(255),
                    Textarea::make("quote.{$locale}")
                        ->label(__('admin.fields.quote'))
                        ->rows(2),
                    RichEditor::make("biography.{$locale}")
                        ->label(__('admin.fields.biography')),
                ]),
                Section::make(__('admin.saints.images'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('portrait_path')
                            ->label(__('admin.fields.portrait'))
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('saints/portraits'),
                        FileUpload::make('gallery')
                            ->label(__('admin.fields.gallery'))
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->disk('public')
                            ->directory('saints/gallery'),
                    ]),
                Section::make(__('admin.saints.unlock'))
                    ->description(__('admin.saints.unlock_help'))
                    ->columnSpanFull()
                    ->schema([
                        Select::make('topics')
                            ->hiddenLabel()
                            ->relationship('topics', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Topic $record): string => (string) $record->translate('title'))
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ]),
            ]);
    }
}
