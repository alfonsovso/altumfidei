<?php

namespace App\Filament\Resources\PapalDocuments\Schemas;

use App\Enums\DocumentKind;
use App\Filament\Support\CatechismRefsInput;
use App\Filament\Support\Translatable;
use App\Models\Pope;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PapalDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('pope_id')
                            ->label(__('admin.popes.singular'))
                            ->relationship('pope', 'slug')
                            ->getOptionLabelFromRecordUsing(fn (Pope $record): string => $record->label())
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('kind')
                            ->label(__('admin.fields.kind'))
                            ->options(DocumentKind::class)
                            ->default(DocumentKind::Encyclical)
                            ->required(),
                        TextInput::make('year')
                            ->label(__('admin.papal_documents.year'))
                            ->numeric()
                            ->required(),
                        TextInput::make('url')
                            ->label(__('admin.fields.url'))
                            ->url()
                            ->maxLength(500)
                            ->columnSpan(2),
                        CatechismRefsInput::make(),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(true),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    TextInput::make("subject.{$locale}")
                        ->label(__('admin.papal_documents.subject'))
                        ->maxLength(255),
                    Textarea::make("quote.{$locale}")
                        ->label(__('admin.papal_documents.quote'))
                        ->rows(2),
                    RichEditor::make("summary.{$locale}")
                        ->label(__('admin.fields.summary')),
                ]),
            ]);
    }
}
