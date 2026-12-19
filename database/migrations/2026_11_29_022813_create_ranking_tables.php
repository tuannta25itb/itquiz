<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranking_periods', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);          // week | month
            $table->string('period_key', 10);    // 2026-W47 | 2026-11
            $table->date('starts_on');
            $table->date('ends_on');
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['type', 'period_key']);
        });

        Schema::create('ranking_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ranking_period_id')->constrained()->cascadeOnDelete();
            $table->string('metric', 10);        // xp | level | streak
            $table->unsignedInteger('position');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->unsignedInteger('value');
            $table->timestamps();

            $table->index(['ranking_period_id', 'metric', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranking_entries');
        Schema::dropIfExists('ranking_periods');
    }
};