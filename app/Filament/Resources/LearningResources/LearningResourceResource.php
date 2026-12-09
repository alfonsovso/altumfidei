<?php

namespace App\Filament\Resources\LearningResources;

use App\Filament\NavigationGroup;
use App\Filament\Resources\LearningResources\Pages\CreateLearningResource;
use App\Filament\Resources\LearningResources\Pages\EditLearningResource;
use App\Filament\Resources\LearningResources\Pages\ListLearningResources;
use App\Filament\Resources\LearningResources\Schemas\LearningResourceForm;
use App\Filament\Resources\LearningResources\Tables\LearningResourcesTable;
use App\Models\LearningResource;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class LearningResourceResource extends Resource
{
    protected static ?string $model = LearningResource::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Study;

    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return __('admin.resources.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof LearningResource ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return LearningResourceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LearningResourcesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLearningResources::route('/'),
            'create' => CreateLearningResource::route('/create'),
            'edit' => EditLearningResource::route('/{record}/edit'),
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
