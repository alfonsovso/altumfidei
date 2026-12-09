<?php

namespace App\Filament\Resources\Popes;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Popes\Pages\CreatePope;
use App\Filament\Resources\Popes\Pages\EditPope;
use App\Filament\Resources\Popes\Pages\ListPopes;
use App\Filament\Resources\Popes\Schemas\PopeForm;
use App\Filament\Resources\Popes\Tables\PopesTable;
use App\Models\Pope;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PopeResource extends Resource
{
    protected static ?string $model = Pope::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::School;

    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('admin.popes.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.popes.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Pope ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return PopeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PopesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPopes::route('/'),
            'create' => CreatePope::route('/create'),
            'edit' => EditPope::route('/{record}/edit'),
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
