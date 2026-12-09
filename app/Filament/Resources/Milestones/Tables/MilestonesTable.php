<?php

namespace App\Filament\Resources\Milestones\Tables;

use App\Filament\Support\Translatable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MilestonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('period')
                    ->label(__('admin.fields.period')),
                TextColumn::make('happened_on')
                    ->label(__('admin.fields.happened_on'))
                    ->date(),
                TextColumn::make('reflections_count')
                    ->label(__('admin.reflections.plural'))
                    ->counts('reflections')
                    ->badge(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label(__('admin.fields.is_published')),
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
