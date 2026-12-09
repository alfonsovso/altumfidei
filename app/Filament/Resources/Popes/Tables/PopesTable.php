<?php

namespace App\Filament\Resources\Popes\Tables;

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

class PopesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('start_year', 'desc')
            ->columns([
                Translatable::column('name')
                    ->label(__('admin.fields.name'))
                    ->weight('medium'),
                TextColumn::make('start_year')
                    ->label(__('admin.popes.start_year'))
                    ->sortable(),
                TextColumn::make('end_year')
                    ->label(__('admin.popes.end_year')),
                TextColumn::make('documents_count')
                    ->label(__('admin.papal_documents.plural'))
                    ->counts('documents')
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
