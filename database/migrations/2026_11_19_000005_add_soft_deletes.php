<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Everything goes to the trash first and can be restored from Filament.
 */
return new class extends Migration
{
    /** @var array<int, string> */
    private array $tables = ['users', 'stages', 'topics', 'knowledge_nodes', 'node_connections', 'saints', 'site_sections', 'ui_texts'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // A trashed connection must not block creating the same connection again;
        // uniqueness among live connections is validated in the form.
        Schema::table('node_connections', function (Blueprint $table) {
            $table->index('source_id');
            $table->dropUnique(['source_id', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::table('node_connections', function (Blueprint $table) {
            $table->unique(['source_id', 'target_id']);
            $table->dropIndex(['source_id']);
        });

        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
