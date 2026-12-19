<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
             $table->string('role')->default('user')->after('password');
        $table->unsignedInteger('xp')->default(0)->after('role');
        $table->unsignedInteger('level')->default(1)->after('xp');
        $table->unsignedInteger('streak')->default(0)->after('level');
        $table->date('last_active_date')->nullable()->after('streak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
             $table->dropColumn(['role', 'xp', 'level', 'streak', 'last_active_date']);
        });
    }
};
