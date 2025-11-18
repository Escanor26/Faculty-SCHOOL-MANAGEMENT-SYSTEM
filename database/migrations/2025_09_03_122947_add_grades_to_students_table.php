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
        // Check if students table exists and modify accordingly
        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                // Add columns if they don't exist
                if (!Schema::hasColumn('students', 'preliminaries')) {
                    $table->decimal('preliminaries', 5, 2)->nullable()->after('status');
                }
                if (!Schema::hasColumn('students', 'midterms')) {
                    $table->decimal('midterms', 5, 2)->nullable()->after('preliminaries');
                }
                if (!Schema::hasColumn('students', 'finals')) {
                    $table->decimal('finals', 5, 2)->nullable()->after('midterms');
                }
                if (!Schema::hasColumn('students', 'final_grade')) {
                    $table->decimal('final_grade', 5, 2)->nullable()->after('finals');
                }
                
                // Add index for better query performance
                if (!Schema::hasIndex('students', ['student_id', 'schedule_id'])) {
                    $table->index(['student_id', 'schedule_id']);
                }
            });
        } else {
            // Create students table if it doesn't exist
            Schema::create('students', function (Blueprint $table) {
                $table->id();
                $table->string('student_id', 50);
                $table->string('fullname');
                $table->string('status')->default('Active');
                $table->decimal('preliminaries', 5, 2)->nullable();
                $table->decimal('midterms', 5, 2)->nullable();
                $table->decimal('finals', 5, 2)->nullable();
                $table->decimal('final_grade', 5, 2)->nullable();
                $table->unsignedBigInteger('schedule_id');
                $table->timestamps();
                
                // Indexes
                $table->index(['student_id', 'schedule_id']);
                $table->index('schedule_id');
                
                // Foreign key constraint
                $table->foreign('schedule_id')->references('id')->on('schedules')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                // Drop added columns if they exist
                if (Schema::hasColumn('students', 'preliminaries')) {
                    $table->dropColumn('preliminaries');
                }
                if (Schema::hasColumn('students', 'midterms')) {
                    $table->dropColumn('midterms');
                }
                if (Schema::hasColumn('students', 'finals')) {
                    $table->dropColumn('finals');
                }
                if (Schema::hasColumn('students', 'final_grade')) {
                    $table->dropColumn('final_grade');
                }
            });
        }
    }
};