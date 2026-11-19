# Graph Report - altumfidei  (2026-11-18)

## Corpus Check
- 211 files · ~33,801 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 962 nodes · 1963 edges · 102 communities (33 shown, 15 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 12 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `474f9c8c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Saint
- scripts
- composer.json
- Stage
- SiteSectionResource.php
- AdminPanelProvider.php
- Illuminate\Database\Migrations\Migration
- dependencies
- Topic
- Locales
- require-dev
- ⚡security.blade.php
- ResourcesTest.php
- config
- SaintResource.php
- Illuminate\Database\Eloquent\Factories\Factory
- Translatable
- Roles
- ⚡two-factor-setup-modal.blade.php
- console.php
- Illuminate\Contracts\View\View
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
- UiTextResource.php
- Filament\Tables\Table
- Filament\Resources\Pages\CreateRecord
- KnowledgeNode
- Filament\Resources\Pages\ListRecords
- StageResource.php
- KnowledgeGraph
- RolePolicy
- SiteSection
- require
- KnowledgeNodeResource.php
- Illuminate\Database\Eloquent\Builder
- psr-4
- Illuminate\Auth\Access\HandlesAuthorization
- laravel
- keywords
- site.blade.php

## God Nodes (most connected - your core abstractions)
1. `Topic` - 42 edges
2. `User` - 41 edges
3. `Stage` - 40 edges
4. `KnowledgeNode` - 39 edges
5. `SiteSection` - 34 edges
6. `Translatable` - 31 edges
7. `Saint` - 30 edges
8. `UiText` - 30 edges
9. `HasTranslations` - 21 edges
10. `Translatable` - 20 edges

## Surprising Connections (you probably didn't know these)
- `userWithRole()` --calls--> `User`  [EXTRACTED]
  tests/Pest.php → app/Models/User.php
- `LocaleController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/LocaleController.php → app/Http/Controllers/Controller.php
- `KnowledgeNode` --mixes_in--> `HasTranslations`  [EXTRACTED]
  app/Models/KnowledgeNode.php → app/Models/Concerns/HasTranslations.php
- `Saint` --mixes_in--> `HasTranslations`  [EXTRACTED]
  app/Models/Saint.php → app/Models/Concerns/HasTranslations.php
- `SiteSection` --mixes_in--> `HasTranslations`  [EXTRACTED]
  app/Models/SiteSection.php → app/Models/Concerns/HasTranslations.php

## Import Cycles
- None detected.

## Communities (102 total, 15 thin omitted)

### Community 1 - "scripts"
Cohesion: 0.06
Nodes (37): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+29 more)

### Community 2 - "composer.json"
Cohesion: 0.18
Nodes (10): autoload-dev, psr-4, description, license, minimum-stability, name, prefer-stable, Tests\\ (+2 more)

### Community 4 - "SiteSectionResource.php"
Cohesion: 0.18
Nodes (5): CreateSiteSection, ListSiteSections, SiteSectionResource, SiteSectionsTable, Illuminate\Database\Eloquent\SoftDeletingScope

### Community 5 - "AdminPanelProvider.php"
Cohesion: 0.06
Nodes (27): AppServiceProvider, AdminPanelProvider, FortifyServiceProvider, BezhanSalleh\FilamentShield\FilamentShieldPlugin, Carbon\CarbonImmutable, Filament\Actions\Action, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession (+19 more)

### Community 6 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.09
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 7 - "dependencies"
Cohesion: 0.06
Nodes (32): concurrently, @laravel/multiplex, @laravel/passkeys, laravel-vite-plugin, lightningcss-linux-x64-gnu, dependencies, concurrently, @laravel/passkeys (+24 more)

### Community 8 - "Topic"
Cohesion: 0.06
Nodes (32): HasTranslations, static, Translatable, NodeConnection, Topic, User, FormationSeeder, Filament\Models\Contracts\FilamentUser (+24 more)

### Community 9 - "Locales"
Cohesion: 0.06
Nodes (28): LocaleController, RedirectPanelUsers, SetLocale, FilamentLogoutResponse, LoginResponse, Logout, Locales, Closure (+20 more)

### Community 10 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+3 more)

### Community 11 - "⚡security.blade.php"
Cohesion: 0.25
Nodes (7): closeDeleteModal, confirmDelete({{ $passkey[, deletePasskey, disable, $dispatch(, pages, partials.settings-heading

### Community 12 - "ResourcesTest.php"
Cohesion: 0.09
Nodes (27): EditKnowledgeNode, OutgoingConnectionsRelationManager, EditSaint, EditSiteSection, EditStage, TopicsRelationManager, EditTopic, EditUiText (+19 more)

### Community 13 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 14 - "SaintResource.php"
Cohesion: 0.31
Nodes (4): SaintResource, SaintsTable, BackedEnum, Filament\Resources\Resource

### Community 15 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.07
Nodes (17): NodeType, KnowledgeNodeFactory, NodeConnectionFactory, SaintFactory, SiteSectionFactory, static, StageFactory, static (+9 more)

### Community 16 - "Translatable"
Cohesion: 0.09
Nodes (19): KnowledgeNodeForm, SaintForm, SiteSectionForm, StageForm, TopicForm, UiTextForm, UserForm, Translatable (+11 more)

### Community 17 - "Roles"
Cohesion: 0.05
Nodes (24): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, Roles, DatabaseSeeder, RolesAndPermissionsSeeder, UserSeeder (+16 more)

### Community 18 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 20 - "Illuminate\Contracts\View\View"
Cohesion: 0.09
Nodes (13): Controller, GraphController, HomeController, NodeController, SaintController, StageController, TopicController, GraphBuilder (+5 more)

### Community 23 - "Illuminate\Foundation\Auth\User"
Cohesion: 0.14
Nodes (3): TopicPolicy, UserPolicy, Illuminate\Foundation\Auth\User

### Community 32 - "UiTextResource.php"
Cohesion: 0.17
Nodes (5): NavigationGroup, CreateUiText, ListUiTexts, UiTextsTable, UiTextResource

### Community 33 - "Filament\Tables\Table"
Cohesion: 0.22
Nodes (6): CreateUser, EditUser, UsersTable, UserResource, Filament\Tables\Table, UnitEnum

### Community 34 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.60
Nodes (3): CreateSaint, CreateTopic, Filament\Resources\Pages\CreateRecord

### Community 35 - "KnowledgeNode"
Cohesion: 0.13
Nodes (3): KnowledgeNode, KnowledgeNodePolicy, Illuminate\Database\Eloquent\Relations\HasMany

### Community 36 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.26
Nodes (5): ListSaints, ListTopics, ListUsers, Filament\Actions\CreateAction, Filament\Resources\Pages\ListRecords

### Community 37 - "StageResource.php"
Cohesion: 0.18
Nodes (4): CreateStage, ListStages, StageResource, StagesTable

### Community 38 - "KnowledgeGraph"
Cohesion: 0.20
Nodes (7): bindMobileMenu(), bindThemeToggle(), boot(), revealOnScroll(), el(), KnowledgeGraph, mountGraphs()

### Community 51 - "SiteSection"
Cohesion: 0.06
Nodes (10): SiteSection, UiText, SiteSectionPolicy, UiTextPolicy, roman(), site_section(), ui(), Roman (+2 more)

### Community 52 - "require"
Cohesion: 0.18
Nodes (11): require, bezhansalleh/filament-shield, filament/filament, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze (+3 more)

### Community 67 - "KnowledgeNodeResource.php"
Cohesion: 0.17
Nodes (5): KnowledgeNodeResource, CreateKnowledgeNode, ListKnowledgeNodes, KnowledgeNodesTable, Filament\Support\Icons\Heroicon

### Community 72 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.14
Nodes (3): TopicsTable, TopicResource, Illuminate\Database\Eloquent\Builder

### Community 73 - "psr-4"
Cohesion: 0.29
Nodes (7): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\, app/Support/helpers.php

### Community 75 - "laravel"
Cohesion: 0.40
Nodes (5): extra, laravel, post-create-project, dont-discover, installer

### Community 78 - "keywords"
Cohesion: 0.67
Nodes (3): keywords, framework, laravel

## Knowledge Gaps
- **102 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+97 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 325 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **15 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Topic` to `Filament\Tables\Table`, `Locales`, `ResourcesTest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Roles`, `Illuminate\Foundation\Auth\User`?**
  _High betweenness centrality (0.118) - this node is a cross-community bridge._
- **Why does `Topic` connect `Topic` to `Illuminate\Database\Eloquent\Builder`, `Illuminate\Auth\Access\HandlesAuthorization`, `ResourcesTest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Translatable`, `Illuminate\Contracts\View\View`, `Illuminate\Foundation\Auth\User`?**
  _High betweenness centrality (0.046) - this node is a cross-community bridge._
- **Why does `Stage` connect `Stage` to `KnowledgeNode`, `StageResource.php`, `Topic`, `Illuminate\Database\Eloquent\Builder`, `Illuminate\Auth\Access\HandlesAuthorization`, `ResourcesTest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Translatable`, `Roles`, `Illuminate\Contracts\View\View`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _102 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Saint` be split into smaller, more focused modules?**
  _Cohesion score 0.14035087719298245 - nodes in this community are weakly interconnected._
- **Should `scripts` be split into smaller, more focused modules?**
  _Cohesion score 0.057057057057057055 - nodes in this community are weakly interconnected._
- **Should `AdminPanelProvider.php` be split into smaller, more focused modules?**
  _Cohesion score 0.06153846153846154 - nodes in this community are weakly interconnected._