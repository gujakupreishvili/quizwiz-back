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
        Schema::table('questions', function (Blueprint $table) {
                 $table->dropForeign(['quiz-id']);
                 $table->renameColumn('quiz-id', 'quiz_id');
                 $table->foreign('quiz_id')->references('id')->on('quizzes')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['quiz_id']);
            $table->renameColumn('quiz_id', 'quiz-id');
            $table->foreign('quiz-id')->references('id')->on('quizzes')->cascadeOnDelete();
        });
    }
};
