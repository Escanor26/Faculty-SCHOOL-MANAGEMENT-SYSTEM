<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('self_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('evaluatee_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->json('responses')->nullable();
            $table->text('comments')->nullable();
            $table->text('strengths')->nullable();
            $table->text('suggestions')->nullable();
            $table->date('observation_date')->nullable();
            $table->json('settings')->nullable();
            $table->json('participants')->nullable();
            $table->string('faculty_signature')->nullable();
            $table->float('total_score')->nullable();
            $table->string('descriptive_rating')->nullable();
            $table->timestamps();

            $table->index('evaluator_id');
            $table->index('evaluatee_id');
            $table->index('observation_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('self_evaluations');
    }
};
