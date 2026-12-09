<?php

namespace App\Filament\Resources\PrayerIntentions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PrayerIntentionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        Select::make('user_id')
                            ->label(__('admin.fields.user'))
                            ->relationship('user', 'name')
                            ->searchable(),
                        Toggle::make('is_anonymous')
                            ->label(__('admin.intentions.anonymous'))
                            ->inline(false),
                        Toggle::make('is_approved')
                            ->label(__('admin.fields.is_approved'))
                            ->inline(false),
                        TextInput::make('prayers_count')
                            ->label(__('admin.intentions.prayers_count'))
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
                        Textarea::make('body')
                            ->label(__('admin.fields.body'))
                            ->required()
                            ->maxLength(600)
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
