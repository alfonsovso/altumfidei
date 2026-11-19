<?php

namespace App\Filament\Resources\KnowledgeNodes\Schemas;

use App\Enums\NodeType;
use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KnowledgeNodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('type')
                            ->label(__('admin.fields.type'))
                            ->options(NodeType::class)
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('reference')
                            ->label(__('admin.fields.reference'))
                            ->helperText(__('admin.nodes.reference_help'))
                            ->maxLength(255),
                        TextInput::make('url')
                            ->label(__('admin.fields.url'))
                            ->url()
                            ->maxLength(255),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("description.{$locale}")
                        ->label(__('admin.fields.description'))
                        ->rows(5),
                ]),
            ]);
    }
}
