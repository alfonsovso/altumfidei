<?php

namespace App\Filament\Resources\KnowledgeNodes;

use App\Filament\NavigationGroup;
use App\Filament\Resources\KnowledgeNodes\Pages\CreateKnowledgeNode;
use App\Filament\Resources\KnowledgeNodes\Pages\EditKnowledgeNode;
use App\Filament\Resources\KnowledgeNodes\Pages\ListKnowledgeNodes;
use App\Filament\Resources\KnowledgeNodes\RelationManagers\OutgoingConnectionsRelationManager;
use App\Filament\Resources\KnowledgeNodes\Schemas\KnowledgeNodeForm;
use App\Filament\Resources\KnowledgeNodes\Tables\KnowledgeNodesTable;
use App\Models\Contracts\Translatable;
use App\Models\KnowledgeNode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class KnowledgeNodeResource extends Resource
{
    protected static ?string $model = KnowledgeNode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Formation;

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.nodes.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.nodes.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Translatable ? $record->translate('title') : null;
    }

    public static function form(Schema $schema): Schema
    {
        return KnowledgeNodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KnowledgeNodesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            OutgoingConnectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKnowledgeNodes::route('/'),
            'create' => CreateKnowledgeNode::route('/create'),
            'edit' => EditKnowledgeNode::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
