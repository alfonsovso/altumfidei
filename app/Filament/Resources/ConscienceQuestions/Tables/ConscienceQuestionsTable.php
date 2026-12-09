<?php

namespace App\Filament\Resources\ConscienceQuestions\Tables;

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

class ConscienceQuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('commandment')
            ->columns([
                TextColumn::make('commandment')
                    ->label(__('admin.fields.commandment'))
                    ->formatStateUsing(fn (int $state): string => roman($state))
                    ->sortable(),
                Translatable::column('question')
                    ->label(__('admin.fields.question'))
                    ->wrap(),
                TextColumn::make('position')
                    ->label(__('admin.fields.position'))
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('commandment')
                    ->label(__('admin.fields.commandment'))
                    ->options(fn (): array => collect(range(1, 10))->mapWithKeys(fn (int $n): array => [$n => roman($n)])->all()),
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
