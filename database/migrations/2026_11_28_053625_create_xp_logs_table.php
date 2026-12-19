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
    Schema::create('xp_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('quiz_attempt_id')->nullable()->constrained()->nullOnDelete();
        $table->unsignedInteger('amount');
        $table->unsignedInteger('level_before');
        $table->unsignedInteger('level_after');
        $table->unsignedInteger('streak');
        $table->timestamps();

        $table->index(['created_at', 'user_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xp_logs');
    }
};
