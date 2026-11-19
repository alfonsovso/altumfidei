<?php

namespace App\Filament\Resources\UiTexts;

use App\Filament\NavigationGroup;
use App\Filament\Resources\UiTexts\Pages\CreateUiText;
use App\Filament\Resources\UiTexts\Pages\EditUiText;
use App\Filament\Resources\UiTexts\Pages\ListUiTexts;
use App\Filament\Resources\UiTexts\Schemas\UiTextForm;
use App\Filament\Resources\UiTexts\Tables\UiTextsTable;
use App\Models\UiText;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class UiTextResource extends Resource
{
    protected static ?string $model = UiText::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Website;

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.ui_texts.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.ui_texts.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof UiText ? $record->key : null;
    }

    public static function form(Schema $schema): Schema
    {
        return UiTextForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UiTextsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUiTexts::route('/'),
            'create' => CreateUiText::route('/create'),
            'edit' => EditUiText::route('/{record}/edit'),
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
