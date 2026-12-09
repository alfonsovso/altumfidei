<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Journal and study library: reflections (with reader comments), questions and doubts,
 * glossary, prayers, resources and the examination of conscience.
 *
 * `catechism_refs` holds the paragraph numbers of the Catechism (CIC) as a JSON array of ints.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reflections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->json('catechism_refs')->nullable();
            $table->string('scripture_refs')->nullable();
            // Unpublished reflections are private notes, only visible to the panel team.
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reflection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->json('question');
            $table->json('answer')->nullable();
            $table->json('catechism_refs')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('glossary_terms', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('term');
            $table->json('definition')->nullable();
            $table->json('catechism_refs')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('prayers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 32)->index();
            $table->json('title');
            $table->json('text')->nullable();
            $table->text('latin_text')->nullable();
            $table->json('note')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 32)->index();
            $table->json('title');
            $table->string('author')->nullable();
            $table->string('url', 500)->nullable();
            $table->json('description')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('conscience_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('commandment')->index();
            $table->json('question');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // Month and day of the feast, so the site can show the "saint of the day".
        Schema::table('saints', function (Blueprint $table) {
            $table->unsignedTinyInteger('feast_month')->nullable()->after('feast_day');
            $table->unsignedTinyInteger('feast_day_number')->nullable()->after('feast_month');
        });
    }

    public function down(): void
    {
        Schema::table('saints', function (Blueprint $table) {
            $table->dropColumn(['feast_month', 'feast_day_number']);
        });

        Schema::dropIfExists('conscience_questions');
        Schema::dropIfExists('learning_resources');
        Schema::dropIfExists('prayers');
        Schema::dropIfExists('glossary_terms');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('reflections');
    }
};
