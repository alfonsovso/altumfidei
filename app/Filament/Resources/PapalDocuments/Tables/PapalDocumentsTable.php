<?php

namespace App\Filament\Resources\PapalDocuments\Tables;

use App\Enums\DocumentKind;
use App\Filament\Support\Translatable;
use App\Models\PapalDocument;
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

class PapalDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('pope_name')
                    ->label(__('admin.popes.singular'))
                    ->getStateUsing(fn (PapalDocument $record): ?string => $record->pope?->label()),
                TextColumn::make('kind')
                    ->label(__('admin.fields.kind'))
                    ->badge(),
                TextColumn::make('year')
                    ->label(__('admin.papal_documents.year'))
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                SelectFilter::make('pope')->label(__('admin.popes.singular'))->relationship('pope', 'slug'),
                SelectFilter::make('kind')->label(__('admin.fields.kind'))->options(DocumentKind::class),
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
