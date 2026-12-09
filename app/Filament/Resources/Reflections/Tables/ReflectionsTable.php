<?php

namespace App\Filament\Resources\Reflections\Tables;

use App\Enums\DoubtStatus;
use App\Enums\ReflectionType;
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

class ReflectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('type')
                    ->label(__('admin.fields.entry_type'))
                    ->badge(),
                TextColumn::make('doubt_status')
                    ->label(__('admin.fields.doubt_status'))
                    ->badge()
                    ->color(fn ($state): string => $state === DoubtStatus::Open ? 'danger' : 'success'),
                TextColumn::make('catechism_refs')
                    ->label(__('admin.fields.catechism_refs'))
                    ->badge(),
                TextColumn::make('comments_count')
                    ->label(__('admin.comments.plural'))
                    ->counts('comments')
                    ->badge(),
                TextColumn::make('published_at')
                    ->label(__('admin.fields.published_at'))
                    ->date()
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label(__('admin.fields.is_published')),
                SelectFilter::make('type')->label(__('admin.fields.entry_type'))->options(ReflectionType::class),
                SelectFilter::make('doubt_status')->label(__('admin.fields.doubt_status'))->options(DoubtStatus::class),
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
