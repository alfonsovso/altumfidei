<?php

namespace App\Filament\Resources\Topics\Tables;

use App\Filament\Support\Translatable;
use App\Models\Stage;
use App\Models\Topic;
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

class TopicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('stage'))
            ->defaultSort('position')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium'),
                TextColumn::make('stage_id')
                    ->label(__('admin.stages.singular'))
                    ->formatStateUsing(fn (Topic $record): ?string => $record->stage->translate('title'))
                    ->sortable(),
                TextColumn::make('nodes_count')
                    ->label(__('admin.nodes.plural'))
                    ->counts('nodes')
                    ->badge(),
                TextColumn::make('position')
                    ->label(__('admin.fields.position'))
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('stage_id')
                    ->label(__('admin.stages.singular'))
                    ->options(fn (): array => Stage::query()->ordered()->get()->mapWithKeys(
                        fn (Stage $stage): array => [$stage->id => $stage->translate('title')],
                    )->all()),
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
