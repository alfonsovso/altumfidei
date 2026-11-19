<?php

namespace App\Filament\Resources\KnowledgeNodes\Tables;

use App\Enums\NodeType;
use App\Filament\Support\Translatable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class KnowledgeNodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium'),
                TextColumn::make('type')
                    ->label(__('admin.fields.type'))
                    ->badge(),
                TextColumn::make('reference')
                    ->label(__('admin.fields.reference'))
                    ->searchable(),
                TextColumn::make('topics_count')
                    ->label(__('admin.topics.plural'))
                    ->counts('topics')
                    ->badge(),
                TextColumn::make('outgoing_connections_count')
                    ->label(__('admin.connections.plural'))
                    ->counts('outgoingConnections')
                    ->badge(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('type')
                    ->label(__('admin.fields.type'))
                    ->options(NodeType::class),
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
