<?php

namespace App\Filament\Resources\ChurchEntities\Tables;

use App\Enums\ChurchCategory;
use App\Enums\RiteFamily;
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
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ChurchEntitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                Translatable::column('name')
                    ->label(__('admin.fields.name'))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('category')
                    ->label(__('admin.fields.category'))
                    ->badge(),
                TextColumn::make('tradition')
                    ->label(__('admin.churches.tradition'))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('founded')
                    ->label(__('admin.churches.founded')),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                SelectFilter::make('category')->label(__('admin.fields.category'))->options(ChurchCategory::class),
                SelectFilter::make('tradition')->label(__('admin.churches.tradition'))->options(RiteFamily::class),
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
