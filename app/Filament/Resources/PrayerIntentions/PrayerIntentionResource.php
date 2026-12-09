<?php

namespace App\Filament\Resources\PrayerIntentions;

use App\Filament\NavigationGroup;
use App\Filament\Resources\PrayerIntentions\Pages\CreatePrayerIntention;
use App\Filament\Resources\PrayerIntentions\Pages\EditPrayerIntention;
use App\Filament\Resources\PrayerIntentions\Pages\ListPrayerIntentions;
use App\Filament\Resources\PrayerIntentions\Schemas\PrayerIntentionForm;
use App\Filament\Resources\PrayerIntentions\Tables\PrayerIntentionsTable;
use App\Models\PrayerIntention;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

class PrayerIntentionResource extends Resource
{
    protected static ?string $model = PrayerIntention::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Community;

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('admin.intentions.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.intentions.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof PrayerIntention ? Str::limit($record->body, 50) : null;
    }

    public static function form(Schema $schema): Schema
    {
        return PrayerIntentionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PrayerIntentionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPrayerIntentions::route('/'),
            'create' => CreatePrayerIntention::route('/create'),
            'edit' => EditPrayerIntention::route('/{record}/edit'),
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
