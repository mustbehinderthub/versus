<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('image_url');
            $table->string('storage_path');
            $table->text('caption')->nullable();
            $table->bigInteger('score')->default(0);
            $table->bigInteger('xp')->default(0);
            $table->integer('battle_count')->default(0);
            $table->integer('win_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'category_id']);
            $table->index(['category_id', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_entries');
    }
};
