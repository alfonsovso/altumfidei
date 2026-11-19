<?php

namespace App\Filament\Resources\Saints\Tables;

use App\Filament\Support\Translatable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                ImageColumn::make('portrait_path')
                    ->label(__('admin.fields.portrait'))
                    ->disk('public')
                    ->circular(),
                Translatable::column('name')
                    ->label(__('admin.fields.name'))
                    ->weight('medium'),
                TextColumn::make('feast_day')
                    ->label(__('admin.fields.feast_day')),
                TextColumn::make('topics_count')
                    ->label(__('admin.topics.plural'))
                    ->counts('topics')
                    ->badge(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
