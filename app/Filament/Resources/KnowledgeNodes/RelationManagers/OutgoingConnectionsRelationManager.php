<?php

namespace App\Filament\Resources\KnowledgeNodes\RelationManagers;

use App\Filament\Support\Translatable;
use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class OutgoingConnectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'outgoingConnections';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('admin.connections.plural');
    }

    public static function getModelLabel(): string
    {
        return __('admin.connections.singular');
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('target_id')
                    ->label(__('admin.connections.target'))
                    ->options(fn (): array => KnowledgeNode::query()
                        ->whereKeyNot($this->getOwnerRecord()->getKey())
                        ->get()
                        ->mapWithKeys(fn (KnowledgeNode $node): array => [$node->id => $node->type->getLabel().' · '.$node->label()])
                        ->all())
                    ->unique(
                        table: NodeConnection::class,
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('source_id', $this->getOwnerRecord()->getKey())->whereNull('deleted_at'),
                    )
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),
                Translatable::tabs(fn (string $locale): array => [
                    TextInput::make("relation.{$locale}")
                        ->label(__('admin.connections.relation'))
                        ->placeholder(__('admin.connections.relation_placeholder'))
                        ->maxLength(255),
                ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('target'))
            ->columns([
                TextColumn::make('target_id')
                    ->label(__('admin.connections.target'))
                    ->formatStateUsing(fn (NodeConnection $record): string => $record->target->label()),
                TextColumn::make('target.type')
                    ->label(__('admin.fields.type'))
                    ->badge(),
                TextColumn::make('relation')
                    ->label(__('admin.connections.relation'))
                    ->getStateUsing(fn (NodeConnection $record): ?string => $record->translate('relation')),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
