<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('question_type')->default('choice'); // choice | error_fix | arrange
            $table->string('context');
            $table->text('question_text');
            $table->string('visual_type')->nullable();
            $table->json('options');
            $table->unsignedTinyInteger('correct_index')->default(0);
            $table->text('hint');
            $table->text('explanation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
