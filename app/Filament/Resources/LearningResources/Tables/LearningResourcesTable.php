<?php

namespace App\Filament\Resources\LearningResources\Tables;

use App\Enums\ResourceKind;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class LearningResourcesTable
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
                TextColumn::make('author')
                    ->label(__('admin.fields.author'))
                    ->searchable(),
                TextColumn::make('kind')
                    ->label(__('admin.fields.kind'))
                    ->badge(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                SelectFilter::make('kind')->label(__('admin.fields.kind'))->options(ResourceKind::class),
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
