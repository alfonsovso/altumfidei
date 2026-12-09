<?php

namespace App\Filament\Resources\Comments\Tables;

use App\Enums\CommentKind;
use App\Models\Comment;
use App\Models\Contracts\Commentable;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with(['user', 'commentable']))
            ->columns([
                TextColumn::make('body')
                    ->label(__('admin.fields.body'))
                    ->limit(90)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label(__('admin.fields.user')),
                TextColumn::make('kind')
                    ->label(__('admin.fields.kind'))
                    ->badge()
                    ->color(fn (Comment $record): string => $record->isCorrection() ? 'danger' : 'gray'),
                TextColumn::make('target')
                    ->label(__('admin.comments.target'))
                    ->getStateUsing(fn (Comment $record): ?string => $record->targetLabel())
                    ->description(fn (Comment $record) => $record->parent_id ? __('admin.comments.is_reply') : null)
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label(__('admin.fields.created_at'))
                    ->since()
                    ->sortable(),
                ToggleColumn::make('is_approved')
                    ->label(__('admin.fields.is_approved')),
            ])
            ->filters([
                TernaryFilter::make('is_approved')->label(__('admin.fields.is_approved')),
                SelectFilter::make('kind')->label(__('admin.fields.kind'))->options(CommentKind::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label(__('admin.comments.approve'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (Comment $record): bool => ! $record->is_approved && ! $record->trashed())
                    ->authorize('update')
                    ->action(fn (Comment $record) => $record->update(['is_approved' => true])),
                Action::make('accept')
                    ->label(__('admin.comments.accept'))
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('warning')
                    ->visible(fn (Comment $record): bool => $record->isCorrection() && ! $record->is_accepted && ! $record->trashed())
                    ->authorize('update')
                    ->action(fn (Comment $record) => $record->update(['is_accepted' => true, 'is_approved' => true])),
                Action::make('open')
                    ->label(__('admin.comments.open'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Comment $record): ?string => $record->commentable instanceof Commentable && $record->commentable->isOpenToCommunity() ? $record->commentable->communityUrl().'#comment-'.$record->id : null, shouldOpenInNewTab: true)
                    ->visible(fn (Comment $record): bool => $record->commentable instanceof Commentable && $record->commentable->isOpenToCommunity()),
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
