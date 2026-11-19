<?php

namespace App\Filament\Resources\SiteSections;

use App\Filament\NavigationGroup;
use App\Filament\Resources\SiteSections\Pages\CreateSiteSection;
use App\Filament\Resources\SiteSections\Pages\EditSiteSection;
use App\Filament\Resources\SiteSections\Pages\ListSiteSections;
use App\Filament\Resources\SiteSections\Schemas\SiteSectionForm;
use App\Filament\Resources\SiteSections\Tables\SiteSectionsTable;
use App\Models\SiteSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class SiteSectionResource extends Resource
{
    protected static ?string $model = SiteSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Website;

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('admin.sections_resource.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.sections_resource.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof SiteSection ? $record->key : null;
    }

    public static function form(Schema $schema): Schema
    {
        return SiteSectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SiteSectionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSiteSections::route('/'),
            'create' => CreateSiteSection::route('/create'),
            'edit' => EditSiteSection::route('/{record}/edit'),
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
