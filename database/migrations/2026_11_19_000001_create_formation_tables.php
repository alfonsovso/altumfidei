<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('subtitle')->nullable();
            $table->json('description')->nullable();
            $table->json('catechism_part')->nullable();
            $table->unsignedTinyInteger('range_start')->default(0);
            $table->unsignedTinyInteger('range_end')->default(100);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stage_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('content')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('knowledge_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('type', 32)->index();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('description')->nullable();
            $table->string('reference')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });

        Schema::create('knowledge_node_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('knowledge_node_id')->constrained()->cascadeOnDelete();
            $table->unique(['topic_id', 'knowledge_node_id']);
        });

        Schema::create('node_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained('knowledge_nodes')->cascadeOnDelete();
            $table->foreignId('target_id')->constrained('knowledge_nodes')->cascadeOnDelete();
            $table->json('relation')->nullable();
            $table->timestamps();
            $table->unique(['source_id', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('node_connections');
        Schema::dropIfExists('knowledge_node_topic');
        Schema::dropIfExists('knowledge_nodes');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('stages');
    }
};
