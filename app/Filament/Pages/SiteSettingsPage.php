<?php

namespace App\Filament\Pages;

use App\Filament\NavigationGroup;
use App\Models\Setting;
use App\Support\Roles;
use App\Support\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Site-wide switches: languages, comments, corrections, ratings, reader questions, prayer wall.
 *
 * @property-read Schema $form
 */
class SiteSettingsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Website;

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'ajustes-del-sitio';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('admin.settings.title');
    }

    public function getTitle(): string
    {
        return __('admin.settings.title');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyRole([Roles::SUPER_ADMIN, Roles::ADMIN]);
    }

    public function mount(): void
    {
        $this->form->fill(SiteSettings::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make(__('admin.settings.languages'))
                    ->description(__('admin.settings.languages_help'))
                    ->schema([
                        Toggle::make('english_enabled')->label(__('admin.settings.english_enabled')),
                    ]),
                Section::make(__('admin.settings.community'))
                    ->description(__('admin.settings.community_help'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('comments_enabled')->label(__('admin.settings.comments_enabled')),
                        Toggle::make('comments_require_approval')->label(__('admin.settings.comments_require_approval')),
                        Toggle::make('corrections_enabled')->label(__('admin.settings.corrections_enabled')),
                        Toggle::make('ratings_enabled')->label(__('admin.settings.ratings_enabled')),
                        Toggle::make('reader_questions_enabled')->label(__('admin.settings.reader_questions_enabled')),
                    ]),
                Section::make(__('admin.settings.prayer'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('prayer_wall_enabled')->label(__('admin.settings.prayer_wall_enabled')),
                        Toggle::make('intentions_require_approval')->label(__('admin.settings.intentions_require_approval')),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label(__('admin.settings.save'))
                            ->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $state = $this->form->getState();
        $values = [];
        foreach (array_keys(SiteSettings::DEFAULTS) as $key) {
            $values[$key] = (bool) ($state[$key] ?? false);
        }

        Setting::putMany($values);

        Notification::make()->success()->title(__('admin.settings.saved'))->send();
    }
}
