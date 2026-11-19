<?php

namespace App\Filament\Resources\UiTexts\Tables;

use App\Filament\Support\Translatable;
use App\Models\UiText;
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

class UiTextsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('key')
            ->defaultGroup('group')
            ->columns([
                TextColumn::make('key')
                    ->label(__('admin.fields.key'))
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono'),
                Translatable::column('value')
                    ->label(__('admin.fields.value'))
                    ->limit(80),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('group')
                    ->label(__('admin.fields.group'))
                    ->options(fn (): array => UiText::query()->distinct()->orderBy('group')->pluck('group', 'group')->all()),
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
