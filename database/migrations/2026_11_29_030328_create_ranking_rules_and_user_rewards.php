<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // enum -> string để có thêm giá trị 'rank'
        Schema::table('rewards', function (Blueprint $table) {
            $table->string('unlock_type', 10)->change();
        });

        Schema::create('user_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_id')->constrained()->cascadeOnDelete();
            $table->string('source', 10)->default('rank');
            $table->timestamps();

            $table->unique(['user_id', 'reward_id']);
        });

        Schema::create('ranking_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('period_type', 10);   // week | month | any
            $table->string('metric', 10);        // xp | level | streak
            $table->unsignedSmallInteger('max_position');
            $table->foreignId('badge_id')->nullable()->constrained('badges')->nullOnDelete();
            $table->foreignId('reward_id')->nullable()->constrained('rewards')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranking_rules');
        Schema::dropIfExists('user_rewards');
        // Cột unlock_type giữ nguyên kiểu string (đổi ngược về enum sẽ lỗi nếu đã có giá trị 'rank')
    }
};