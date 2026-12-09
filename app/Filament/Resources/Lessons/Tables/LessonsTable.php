<?php

namespace App\Filament\Resources\Lessons\Tables;

use App\Filament\Support\Translatable;
use App\Models\Lesson;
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

class LessonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                Translatable::column('title')
                    ->label(__('admin.fields.title'))
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('course_title')
                    ->label(__('admin.courses.singular'))
                    ->getStateUsing(fn (Lesson $record): ?string => $record->course?->label()),
                TextColumn::make('authority')
                    ->label(__('admin.fields.authority'))
                    ->badge(),
                TextColumn::make('quiz_count')
                    ->label(__('admin.lessons.quiz'))
                    ->getStateUsing(fn (Lesson $record): int => count($record->quiz ?? []))
                    ->badge(),
                ToggleColumn::make('is_published')
                    ->label(__('admin.fields.is_published')),
            ])
            ->filters([
                SelectFilter::make('course')->label(__('admin.courses.singular'))->relationship('course', 'slug'),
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
