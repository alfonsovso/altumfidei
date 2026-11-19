<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bibliography of each topic: [{title, author, url, note: {es, en}}]
        Schema::table('topics', function (Blueprint $table) {
            $table->json('sources')->nullable()->after('content');
        });

        Schema::create('saints', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name');
            $table->json('epithet')->nullable();
            $table->json('patronage')->nullable();
            $table->json('biography')->nullable();
            $table->json('quote')->nullable();
            $table->string('feast_day')->nullable();
            $table->string('lifespan')->nullable();
            $table->string('portrait_path')->nullable();
            $table->json('gallery')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('saint_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->unique(['saint_id', 'topic_id']);
        });

        // Topics read by each signed-in reader (unlocks the saints gallery).
        Schema::create('topic_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->timestamp('read_at')->useCurrent();
            $table->unique(['user_id', 'topic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topic_reads');
        Schema::dropIfExists('saint_topic');
        Schema::dropIfExists('saints');

        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn('sources');
        });
    }
};
