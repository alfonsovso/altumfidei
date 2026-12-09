<?php

namespace App\Filament\Resources\Milestones\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MilestoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->description(__('admin.milestones.help'))
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        TextInput::make('period')
                            ->label(__('admin.fields.period'))
                            ->helperText(__('admin.milestones.period_help'))
                            ->maxLength(100),
                        DatePicker::make('happened_on')
                            ->label(__('admin.fields.happened_on')),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->inline(false)
                            ->default(false),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("body.{$locale}")
                        ->label(__('admin.fields.body'))
                        ->rows(8),
                ]),
            ]);
    }
}
