<?php

namespace App\Filament\Resources\ConscienceQuestions;

use App\Filament\NavigationGroup;
use App\Filament\Resources\ConscienceQuestions\Pages\CreateConscienceQuestion;
use App\Filament\Resources\ConscienceQuestions\Pages\EditConscienceQuestion;
use App\Filament\Resources\ConscienceQuestions\Pages\ListConscienceQuestions;
use App\Filament\Resources\ConscienceQuestions\Schemas\ConscienceQuestionForm;
use App\Filament\Resources\ConscienceQuestions\Tables\ConscienceQuestionsTable;
use App\Models\ConscienceQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ConscienceQuestionResource extends Resource
{
    protected static ?string $model = ConscienceQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Study;

    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return __('admin.conscience.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.conscience.plural');
    }

    public static function getRecordTitle(?Model $record): ?string
    {
        return $record instanceof ConscienceQuestion ? $record->label() : null;
    }

    public static function form(Schema $schema): Schema
    {
        return ConscienceQuestionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConscienceQuestionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConscienceQuestions::route('/'),
            'create' => CreateConscienceQuestion::route('/create'),
            'edit' => EditConscienceQuestion::route('/{record}/edit'),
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
