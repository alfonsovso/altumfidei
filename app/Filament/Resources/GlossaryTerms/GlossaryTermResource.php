<?php

namespace App\Filament\Resources\GlossaryTerms;

use App\Filament\NavigationGroup;
use App\Filament\Resources\GlossaryTerms\Pages\CreateGlossaryTerm;
use App\Filament\Resources\GlossaryTerms\Pages\EditGlossaryTerm;
use App\Filament\Resources\GlossaryTerms\Pages\ListGlossaryTerms;
use App\Filament\Resources\GlossaryTerms\Schemas\GlossaryTermForm;
use App\Filament\Resources\GlossaryTerms\Tables\GlossaryTermsTable;
use App\Models\GlossaryTerm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class GlossaryTermResource extends Resource
{
    protected static ?string $model = GlossaryTerm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Study;

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('admin.glossary.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.glossary.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof GlossaryTerm ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return GlossaryTermForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GlossaryTermsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGlossaryTerms::route('/'),
            'create' => CreateGlossaryTerm::route('/create'),
            'edit' => EditGlossaryTerm::route('/{record}/edit'),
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
