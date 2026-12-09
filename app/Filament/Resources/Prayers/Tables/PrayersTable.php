<?php

namespace App\Filament\Resources\Prayers\Tables;

use App\Enums\PrayerCategory;
use App\Filament\Support\Translatable;
use App\Models\Prayer;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PrayersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium'),
                TextColumn::make('category')
                    ->label(__('admin.fields.category'))
                    ->badge(),
                IconColumn::make('has_latin')
                    ->label(__('admin.fields.latin_text'))
                    ->boolean()
                    ->getStateUsing(fn (Prayer $record): bool => filled($record->latin_text)),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                SelectFilter::make('category')->label(__('admin.fields.category'))->options(PrayerCategory::class),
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
