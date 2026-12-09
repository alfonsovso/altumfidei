<?php

namespace App\Filament\Resources\PapalDocuments;

use App\Filament\NavigationGroup;
use App\Filament\Resources\PapalDocuments\Pages\CreatePapalDocument;
use App\Filament\Resources\PapalDocuments\Pages\EditPapalDocument;
use App\Filament\Resources\PapalDocuments\Pages\ListPapalDocuments;
use App\Filament\Resources\PapalDocuments\Schemas\PapalDocumentForm;
use App\Filament\Resources\PapalDocuments\Tables\PapalDocumentsTable;
use App\Models\PapalDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PapalDocumentResource extends Resource
{
    protected static ?string $model = PapalDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::School;

    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return __('admin.papal_documents.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.papal_documents.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof PapalDocument ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return PapalDocumentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PapalDocumentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPapalDocuments::route('/'),
            'create' => CreatePapalDocument::route('/create'),
            'edit' => EditPapalDocument::route('/{record}/edit'),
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
