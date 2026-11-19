<?php

namespace App\Filament\Resources\Saints;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Saints\Pages\CreateSaint;
use App\Filament\Resources\Saints\Pages\EditSaint;
use App\Filament\Resources\Saints\Pages\ListSaints;
use App\Filament\Resources\Saints\Schemas\SaintForm;
use App\Filament\Resources\Saints\Tables\SaintsTable;
use App\Models\Saint;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class SaintResource extends Resource
{
    protected static ?string $model = Saint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Formation;

    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('admin.saints.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.saints.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Saint ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return SaintForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaintsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSaints::route('/'),
            'create' => CreateSaint::route('/create'),
            'edit' => EditSaint::route('/{record}/edit'),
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
