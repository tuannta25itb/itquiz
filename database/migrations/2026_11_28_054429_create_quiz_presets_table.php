<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_presets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('question_count');
            $table->unsignedSmallInteger('minutes');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Lượt làm bài ghi nhớ nó thuộc gói đề nào
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->foreignId('preset_id')->nullable()->after('subject_id')
                  ->constrained('quiz_presets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('preset_id');
        });

        Schema::dropIfExists('quiz_presets');
    }
};