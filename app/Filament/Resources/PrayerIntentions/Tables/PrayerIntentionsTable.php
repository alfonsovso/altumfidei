<?php

namespace App\Filament\Resources\PrayerIntentions\Tables;

use App\Models\PrayerIntention;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PrayerIntentionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('body')
                    ->label(__('admin.fields.body'))
                    ->limit(90)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label(__('admin.fields.user'))
                    ->description(fn (PrayerIntention $record) => $record->is_anonymous ? __('admin.intentions.anonymous') : null),
                TextColumn::make('prayers_count')
                    ->label(__('admin.intentions.prayers_count'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('admin.fields.created_at'))
                    ->since()
                    ->sortable(),
                ToggleColumn::make('is_approved')
                    ->label(__('admin.fields.is_approved')),
            ])
            ->filters([
                TernaryFilter::make('is_approved')->label(__('admin.fields.is_approved')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label(__('admin.comments.approve'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (PrayerIntention $record): bool => ! $record->is_approved && ! $record->trashed())
                    ->authorize('update')
                    ->action(fn (PrayerIntention $record) => $record->update(['is_approved' => true])),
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
