# Graph Report - altumfidei  (2026-11-18)

## Corpus Check
- 188 files · ~28,276 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 863 nodes · 1638 edges · 103 communities (37 shown, 18 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `474f9c8c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- User
- scripts
- composer.json
- PasswordValidationRules
- Illuminate\Http\Request
- AdminPanelProvider.php
- Illuminate\Database\Migrations\Migration
- dependencies
- SiteSection
- Illuminate\Http\RedirectResponse
- require-dev
- ⚡security.blade.php
- Filament\Tables\Table
- config
- Pest.php
- Illuminate\Database\Eloquent\Factories\Factory
- Filament\Schemas\Schema
- NodeType
- ⚡two-factor-setup-modal.blade.php
- console.php
- Stage
- ⚡recovery-codes.blade.php
- ⚡profile.blade.php
- Illuminate\Foundation\Auth\User
- header.blade.php
- sidebar.blade.php
- card.blade.php
- simple.blade.php
- split.blade.php
- ⚡appearance.blade.php
- ⚡delete-user-form.blade.php
- Illuminate\Database\Eloquent\Model
- UserResource
- Topic
- KnowledgeNode
- Filament\Resources\Pages\ListRecords
- ResourcesTest.php
- KnowledgeGraph
- RolePolicy
- FortifyServiceProvider.php
- SiteSectionPolicy
- require
- Laravel\Fortify\Features
- KnowledgeNodeResource
- CreateNewUser.php
- TopicResource
- psr-4
- Illuminate\Auth\Access\HandlesAuthorization
- laravel
- AppServiceProvider.php
- Locales
- keywords
- site.blade.php
- ProfileValidationRules.php
- FortifyServiceProvider

## God Nodes (most connected - your core abstractions)
1. `Stage` - 39 edges
2. `User` - 38 edges
3. `KnowledgeNode` - 37 edges
4. `Topic` - 33 edges
5. `SiteSection` - 31 edges
6. `Translatable` - 27 edges
7. `UiText` - 27 edges
8. `HasTranslations` - 19 edges
9. `Translatable` - 18 edges
10. `Locales` - 18 edges

## Surprising Connections (you probably didn't know these)
- `userWithRole()` --calls--> `User`  [EXTRACTED]
  tests/Pest.php → app/Models/User.php
- `CreateNewUser` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Actions/Fortify/CreateNewUser.php → app/Concerns/PasswordValidationRules.php
- `LocaleController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/LocaleController.php → app/Http/Controllers/Controller.php
- `KnowledgeNode` --mixes_in--> `HasTranslations`  [EXTRACTED]
  app/Models/KnowledgeNode.php → app/Models/Concerns/HasTranslations.php
- `Stage` --mixes_in--> `HasTranslations`  [EXTRACTED]
  app/Models/Stage.php → app/Models/Concerns/HasTranslations.php

## Import Cycles
- None detected.

## Communities (103 total, 18 thin omitted)

### Community 0 - "User"
Cohesion: 0.18
Nodes (10): User, Filament\Models\Contracts\FilamentUser, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable (+2 more)

### Community 1 - "scripts"
Cohesion: 0.06
Nodes (37): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+29 more)

### Community 2 - "composer.json"
Cohesion: 0.18
Nodes (10): autoload-dev, psr-4, description, license, minimum-stability, name, prefer-stable, Tests\\ (+2 more)

### Community 3 - "PasswordValidationRules"
Cohesion: 0.38
Nodes (3): ResetUserPassword, PasswordValidationRules, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 4 - "Illuminate\Http\Request"
Cohesion: 0.28
Nodes (8): RedirectPanelUsers, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Request, Symfony\Component\HttpFoundation\Response

### Community 5 - "AdminPanelProvider.php"
Cohesion: 0.09
Nodes (20): AdminPanelProvider, BezhanSalleh\FilamentShield\FilamentShieldPlugin, Filament\Actions\Action, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Pages\Dashboard (+12 more)

### Community 6 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.11
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 7 - "dependencies"
Cohesion: 0.06
Nodes (32): concurrently, @laravel/multiplex, @laravel/passkeys, laravel-vite-plugin, lightningcss-linux-x64-gnu, dependencies, concurrently, @laravel/passkeys (+24 more)

### Community 8 - "SiteSection"
Cohesion: 0.07
Nodes (18): HasTranslations, static, Translatable, NodeConnection, SiteSection, UiText, site_section(), ui() (+10 more)

### Community 9 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.20
Nodes (8): LocaleController, FilamentLogoutResponse, Logout, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Session, Livewire\Features\SupportRedirects\Redirector

### Community 10 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+3 more)

### Community 11 - "⚡security.blade.php"
Cohesion: 0.25
Nodes (7): closeDeleteModal, confirmDelete({{ $passkey[, deletePasskey, disable, $dispatch(, pages, partials.settings-heading

### Community 12 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (20): OutgoingConnectionsRelationManager, KnowledgeNodesTable, SiteSectionsTable, TopicsRelationManager, StagesTable, TopicsTable, UiTextsTable, UsersTable (+12 more)

### Community 13 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 14 - "Pest.php"
Cohesion: 0.25
Nodes (5): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, seedRoles(), userWithRole(), TestCase

### Community 15 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.09
Nodes (13): KnowledgeNodeFactory, NodeConnectionFactory, SiteSectionFactory, static, StageFactory, static, TopicFactory, UiTextFactory (+5 more)

### Community 16 - "Filament\Schemas\Schema"
Cohesion: 0.12
Nodes (15): KnowledgeNodeForm, SiteSectionForm, StageForm, TopicForm, UiTextForm, UserForm, Filament\Forms\Components\DateTimePicker, Filament\Forms\Components\FileUpload (+7 more)

### Community 17 - "NodeType"
Cohesion: 0.08
Nodes (12): NodeType, Roles, DatabaseSeeder, FormationSeeder, RolesAndPermissionsSeeder, UserSeeder, Filament\Support\Contracts\HasColor, Filament\Support\Contracts\HasLabel (+4 more)

### Community 18 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 20 - "Stage"
Cohesion: 0.06
Nodes (13): Controller, GraphController, HomeController, NodeController, StageController, TopicController, Stage, StagePolicy (+5 more)

### Community 23 - "Illuminate\Foundation\Auth\User"
Cohesion: 0.14
Nodes (3): UiTextPolicy, UserPolicy, Illuminate\Foundation\Auth\User

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.17
Nodes (9): NavigationGroup, SiteSectionResource, CreateUiText, UiTextResource, BackedEnum, Filament\Resources\Resource, Filament\Support\Icons\Heroicon, Illuminate\Database\Eloquent\Model (+1 more)

### Community 33 - "UserResource"
Cohesion: 0.16
Nodes (7): EditKnowledgeNode, EditSiteSection, EditUiText, EditUser, UserResource, Filament\Actions\DeleteAction, Filament\Resources\Pages\EditRecord

### Community 36 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.17
Nodes (7): ListKnowledgeNodes, ListSiteSections, ListTopics, ListUiTexts, ListUsers, Filament\Actions\CreateAction, Filament\Resources\Pages\ListRecords

### Community 37 - "ResourcesTest.php"
Cohesion: 0.19
Nodes (6): CreateStage, EditStage, ListStages, StageResource, BezhanSalleh\FilamentShield\Resources\Roles\RoleResource, Filament\Actions\Testing\TestAction

### Community 38 - "KnowledgeGraph"
Cohesion: 0.20
Nodes (7): bindMobileMenu(), bindThemeToggle(), boot(), revealOnScroll(), el(), KnowledgeGraph, mountGraphs()

### Community 50 - "FortifyServiceProvider.php"
Cohesion: 0.18
Nodes (9): LoginResponse, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Cache\RateLimiting\Limit, Illuminate\Http\JsonResponse, Illuminate\Support\Facades\RateLimiter, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Contracts\TwoFactorLoginResponse, Laravel\Fortify\Fortify (+1 more)

### Community 52 - "require"
Cohesion: 0.18
Nodes (11): require, bezhansalleh/filament-shield, filament/filament, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze (+3 more)

### Community 53 - "Laravel\Fortify\Features"
Cohesion: 0.14
Nodes (7): Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\URL, Laravel\Fortify\Features, Livewire\Livewire

### Community 71 - "CreateNewUser.php"
Cohesion: 0.39
Nodes (3): CreateNewUser, ProfileValidationRules, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 72 - "TopicResource"
Cohesion: 0.20
Nodes (6): CreateSiteSection, CreateTopic, EditTopic, TopicResource, CreateUser, Filament\Resources\Pages\CreateRecord

### Community 73 - "psr-4"
Cohesion: 0.29
Nodes (7): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\, app/Support/helpers.php

### Community 75 - "laravel"
Cohesion: 0.40
Nodes (5): extra, laravel, post-create-project, dont-discover, installer

### Community 76 - "AppServiceProvider.php"
Cohesion: 0.24
Nodes (6): AppServiceProvider, Carbon\CarbonImmutable, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Gate, Illuminate\Support\ServiceProvider

### Community 77 - "Locales"
Cohesion: 0.22
Nodes (3): Locales, Filament\Schemas\Components\Tabs, Tabs

### Community 78 - "keywords"
Cohesion: 0.67
Nodes (3): keywords, framework, laravel

### Community 100 - "ProfileValidationRules.php"
Cohesion: 0.25
Nodes (5): Illuminate\Contracts\Validation\ValidationRule, Illuminate\Support\Facades\Validator, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Password, Illuminate\Validation\Rules\Unique

## Knowledge Gaps
- **102 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+97 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 303 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **18 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `Illuminate\Database\Eloquent\Model`, `PasswordValidationRules`, `ProfileValidationRules.php`, `Illuminate\Http\Request`, `ResourcesTest.php`, `CreateNewUser.php`, `SiteSection`, `Pest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `NodeType`, `FortifyServiceProvider.php`, `Laravel\Fortify\Features`, `Illuminate\Foundation\Auth\User`?**
  _High betweenness centrality (0.125) - this node is a cross-community bridge._
- **Why does `Stage` connect `Stage` to `Illuminate\Database\Eloquent\Model`, `ResourcesTest.php`, `SiteSection`, `Filament\Tables\Table`, `Pest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Filament\Schemas\Schema`, `NodeType`?**
  _High betweenness centrality (0.052) - this node is a cross-community bridge._
- **Why does `KnowledgeNode` connect `KnowledgeNode` to `Illuminate\Database\Eloquent\Model`, `ResourcesTest.php`, `SiteSection`, `Illuminate\Auth\Access\HandlesAuthorization`, `Filament\Tables\Table`, `Illuminate\Database\Eloquent\Factories\Factory`, `Filament\Schemas\Schema`, `NodeType`, `Stage`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _102 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `scripts` be split into smaller, more focused modules?**
  _Cohesion score 0.057057057057057055 - nodes in this community are weakly interconnected._
- **Should `AdminPanelProvider.php` be split into smaller, more focused modules?**
  _Cohesion score 0.09486166007905138 - nodes in this community are weakly interconnected._
- **Should `Illuminate\Database\Migrations\Migration` be split into smaller, more focused modules?**
  _Cohesion score 0.11396011396011396 - nodes in this community are weakly interconnected._