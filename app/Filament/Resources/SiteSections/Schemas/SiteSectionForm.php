<?php

namespace App\Filament\Resources\SiteSections\Schemas;

use App\Filament\Support\Translatable;
use App\Models\SiteSection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        TextInput::make('key')
                            ->label(__('admin.fields.key'))
                            ->helperText(__('admin.sections_resource.key_help'))
                            ->required()
                            ->regex('/^[a-z0-9_.-]+$/')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('page')
                            ->label(__('admin.fields.page'))
                            ->options(fn (): array => SiteSection::pages())
                            ->required(),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label(__('admin.fields.is_active'))
                            ->inline(false)
                            ->default(true),
                    ]),
                Translatable::tabs(fn (string $locale): array => [
                    TextInput::make("eyebrow.{$locale}")
                        ->label(__('admin.fields.eyebrow'))
                        ->maxLength(255),
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->maxLength(255),
                    TextInput::make("subtitle.{$locale}")
                        ->label(__('admin.fields.subtitle'))
                        ->maxLength(255),
                    Textarea::make("body.{$locale}")
                        ->label(__('admin.fields.body'))
                        ->rows(5),
                    TextInput::make("cta_label.{$locale}")
                        ->label(__('admin.fields.cta_label'))
                        ->maxLength(255),
                ]),
                Section::make(__('admin.sections.media'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('cta_url')
                            ->label(__('admin.fields.cta_url'))
                            ->helperText(__('admin.sections_resource.cta_url_help'))
                            ->maxLength(255),
                        FileUpload::make('image_path')
                            ->label(__('admin.fields.image'))
                            ->image()
                            ->disk('public')
                            ->directory('sections'),
                    ]),
            ]);
    }
}
