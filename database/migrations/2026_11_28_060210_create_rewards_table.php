<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['frame', 'background']);
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('unlock_type', ['level', 'streak']);
            $table->unsignedSmallInteger('unlock_value');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('frame_id')->nullable()->after('best_streak')
                  ->constrained('rewards')->nullOnDelete();
            $table->foreignId('background_id')->nullable()->after('frame_id')
                  ->constrained('rewards')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('background_id');
            $table->dropConstrainedForeignId('frame_id');
        });

        Schema::dropIfExists('rewards');
    }
};