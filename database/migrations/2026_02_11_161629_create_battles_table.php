<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('voter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('entry_a_id')->nullable()->constrained('category_entries')->nullOnDelete();
            $table->foreignId('entry_b_id')->nullable()->constrained('category_entries')->nullOnDelete();
            $table->foreignId('user_a_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_b_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('winner_entry_id')->nullable()->constrained('category_entries')->nullOnDelete();
            $table->foreignId('winner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('battle_type');
            $table->timestamp('voted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('battles');
    }
};
