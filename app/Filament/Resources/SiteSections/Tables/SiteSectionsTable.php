<?php

namespace App\Filament\Resources\SiteSections\Tables;

use App\Filament\Support\Translatable;
use App\Models\SiteSection;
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

class SiteSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->defaultGroup('page')
            ->columns([
                TextColumn::make('key')
                    ->label(__('admin.fields.key'))
                    ->searchable()
                    ->fontFamily('mono'),
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->limit(60),
                TextColumn::make('page')
                    ->label(__('admin.fields.page'))
                    ->formatStateUsing(fn (string $state): string => SiteSection::pages()[$state] ?? $state)
                    ->badge(),
                TextColumn::make('position')
                    ->label(__('admin.fields.position'))
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label(__('admin.fields.is_active')),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('page')
                    ->label(__('admin.fields.page'))
                    ->options(fn (): array => SiteSection::pages()),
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
