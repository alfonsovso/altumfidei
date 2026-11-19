<?php

namespace App\Filament\Resources\Stages\RelationManagers;

use App\Filament\Resources\Topics\TopicResource;
use App\Filament\Support\Translatable;
use App\Models\Topic;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TopicsRelationManager extends RelationManager
{
    protected static string $relationship = 'topics';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('admin.topics.plural');
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('position')->label('#'),
                Translatable::column('title')->label(__('admin.fields.title')),
                TextColumn::make('nodes_count')
                    ->label(__('admin.nodes.plural'))
                    ->counts('nodes')
                    ->badge(),
                ToggleColumn::make('is_published')->label(__('admin.fields.is_published')),
            ])
            ->headerActions([
                Action::make('createTopic')
                    ->label(__('admin.topics.create'))
                    ->icon('heroicon-o-plus')
                    ->url(fn (): string => TopicResource::getUrl('create', ['stage' => $this->getOwnerRecord()->getKey()])),
            ])
            ->recordActions([
                EditAction::make()
                    ->url(fn (Topic $record): string => TopicResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
