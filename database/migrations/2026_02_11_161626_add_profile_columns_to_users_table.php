<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('avatar_url')->nullable()->after('username');
            $table->text('bio')->nullable()->after('avatar_url');
            $table->bigInteger('total_score')->default(0)->after('bio');
            $table->bigInteger('total_xp')->default(0)->after('total_score');
            $table->integer('level')->default(1)->after('total_xp');

            $table->index('total_score');
            $table->index(['level', 'total_xp']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['total_score']);
            $table->dropIndex(['level', 'total_xp']);
            $table->dropColumn(['username', 'avatar_url', 'bio', 'total_score', 'total_xp', 'level']);
        });
    }
};
