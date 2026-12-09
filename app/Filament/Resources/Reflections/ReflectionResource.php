<?php

namespace App\Filament\Resources\Reflections;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Reflections\Pages\CreateReflection;
use App\Filament\Resources\Reflections\Pages\EditReflection;
use App\Filament\Resources\Reflections\Pages\ListReflections;
use App\Filament\Resources\Reflections\Schemas\ReflectionForm;
use App\Filament\Resources\Reflections\Tables\ReflectionsTable;
use App\Models\Reflection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ReflectionResource extends Resource
{
    protected static ?string $model = Reflection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Study;

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.reflections.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.reflections.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Reflection ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return ReflectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReflectionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReflections::route('/'),
            'create' => CreateReflection::route('/create'),
            'edit' => EditReflection::route('/{record}/edit'),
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
