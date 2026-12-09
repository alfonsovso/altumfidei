<?php

namespace App\Filament\Resources\Prayers;

use App\Filament\NavigationGroup;
use App\Filament\Resources\Prayers\Pages\CreatePrayer;
use App\Filament\Resources\Prayers\Pages\EditPrayer;
use App\Filament\Resources\Prayers\Pages\ListPrayers;
use App\Filament\Resources\Prayers\Schemas\PrayerForm;
use App\Filament\Resources\Prayers\Tables\PrayersTable;
use App\Models\Prayer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PrayerResource extends Resource
{
    protected static ?string $model = Prayer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Study;

    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('admin.prayers.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.prayers.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof Prayer ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return PrayerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PrayersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPrayers::route('/'),
            'create' => CreatePrayer::route('/create'),
            'edit' => EditPrayer::route('/{record}/edit'),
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
