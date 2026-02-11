<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('score_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_entry_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('battle_id')->constrained()->cascadeOnDelete();
            $table->string('event_type');
            $table->integer('score_delta');
            $table->integer('xp_delta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_events');
    }
};
