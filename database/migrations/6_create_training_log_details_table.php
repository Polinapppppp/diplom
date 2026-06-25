<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('training_log_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('log_id')->constrained('training_logs')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->unsignedInteger('exercise_order');
            $table->unsignedInteger('target_time')->nullable();
            $table->unsignedInteger('target_reps')->nullable();
            $table->unsignedInteger('rest_time_sec');
            $table->boolean('is_completed')->default(false);
            $table->integer('actual_value')->nullable();
            $table->integer('sets_completed')->default(0);
            $table->timestamps();

            $table->index(['log_id', 'exercise_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_log_details');
    }
};
