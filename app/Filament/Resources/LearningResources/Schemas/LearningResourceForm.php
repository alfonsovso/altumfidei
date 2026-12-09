<?php

namespace App\Filament\Resources\LearningResources\Schemas;

use App\Enums\ResourceKind;
use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LearningResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('kind')
                            ->label(__('admin.fields.kind'))
                            ->options(ResourceKind::class)
                            ->default(ResourceKind::Book)
                            ->required(),
                        TextInput::make('author')
                            ->label(__('admin.fields.author'))
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(true),
                        TextInput::make('url')
                            ->label(__('admin.fields.url'))
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("description.{$locale}")
                        ->label(__('admin.fields.description'))
                        ->rows(3),
                ]),
            ]);
    }
}
