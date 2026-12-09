<?php

namespace App\Filament\Resources\ChurchEntities;

use App\Filament\NavigationGroup;
use App\Filament\Resources\ChurchEntities\Pages\CreateChurchEntity;
use App\Filament\Resources\ChurchEntities\Pages\EditChurchEntity;
use App\Filament\Resources\ChurchEntities\Pages\ListChurchEntities;
use App\Filament\Resources\ChurchEntities\Schemas\ChurchEntityForm;
use App\Filament\Resources\ChurchEntities\Tables\ChurchEntitiesTable;
use App\Models\ChurchEntity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ChurchEntityResource extends Resource
{
    protected static ?string $model = ChurchEntity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::School;

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.churches.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.churches.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof ChurchEntity ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return ChurchEntityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChurchEntitiesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListChurchEntities::route('/'),
            'create' => CreateChurchEntity::route('/create'),
            'edit' => EditChurchEntity::route('/{record}/edit'),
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
