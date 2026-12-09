<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Site settings, the expressive journal (entry types, open doubts, timeline), the community
 * (threaded comments, corrections, ratings, reader questions), the school (courses, lessons,
 * churches and rites, popes and their documents) and prayer (personal notes, intentions).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // --- Journal ---------------------------------------------------------------------
        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->date('happened_on')->nullable();
            $table->string('period')->nullable();
            $table->json('title');
            $table->json('body')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('reflections', function (Blueprint $table) {
            $table->string('type', 24)->default('reflection')->index()->after('topic_id');
            $table->string('doubt_status', 16)->nullable()->after('type');
            $table->foreignId('resolution_id')->nullable()->after('doubt_status')->constrained('reflections')->nullOnDelete();
            $table->foreignId('milestone_id')->nullable()->after('resolution_id')->constrained()->nullOnDelete();
            $table->string('authority', 16)->default('opinion')->after('milestone_id');
        });

        // --- Community -------------------------------------------------------------------
        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('topic_id')->constrained()->nullOnDelete();
            $table->string('authority', 16)->default('teaching')->after('user_id');
        });

        // Comments now belong to any open content (reflections, questions, lessons) and can
        // be replies or proposed corrections. Only today's development comments existed.
        Schema::dropIfExists('comments');
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->morphs('commentable');
            $table->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 16)->default('comment');
            $table->text('body');
            $table->string('source', 500)->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_accepted')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('rateable');
            $table->unsignedTinyInteger('stars');
            $table->timestamps();
            $table->unique(['user_id', 'rateable_type', 'rateable_id']);
        });

        // --- School ----------------------------------------------------------------------
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('content')->nullable();
            $table->string('authority', 16)->default('teaching');
            $table->json('catechism_refs')->nullable();
            $table->string('scripture_refs')->nullable();
            // [{question: {es, en}, options: [{text: {es, en}, correct: bool}], explanation: {es, en}}]
            $table->json('quiz')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lesson_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->useCurrent();
            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::create('church_entities', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 24)->index();
            $table->string('tradition', 24)->nullable();
            $table->json('name');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->string('founded')->nullable();
            $table->string('url', 500)->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('popes', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name');
            $table->string('birth_name')->nullable();
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->json('summary')->nullable();
            $table->json('biography')->nullable();
            $table->string('portrait_path')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('papal_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pope_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('kind', 32);
            $table->json('title');
            $table->json('subject')->nullable();
            $table->unsignedSmallInteger('year');
            $table->json('summary')->nullable();
            $table->json('quote')->nullable();
            $table->string('url', 500)->nullable();
            $table->json('catechism_refs')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // --- Prayer ----------------------------------------------------------------------
        // Private notebook of each signed-in reader (lectio divina, discernment, free notes).
        Schema::create('personal_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 16)->default('free');
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('prayer_intentions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->unsignedInteger('prayers_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_intentions');
        Schema::dropIfExists('personal_notes');
        Schema::dropIfExists('papal_documents');
        Schema::dropIfExists('popes');
        Schema::dropIfExists('church_entities');
        Schema::dropIfExists('lesson_completions');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('ratings');
        Schema::dropIfExists('comments');

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reflection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('authority');
        });

        Schema::table('reflections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('milestone_id');
            $table->dropConstrainedForeignId('resolution_id');
            $table->dropColumn(['type', 'doubt_status', 'authority']);
        });

        Schema::dropIfExists('milestones');
        Schema::dropIfExists('settings');
    }
};
