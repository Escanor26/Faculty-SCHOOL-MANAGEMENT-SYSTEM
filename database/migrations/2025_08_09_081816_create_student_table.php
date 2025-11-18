<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->onDelete('cascade');
            $table->integer('student_id');
            $table->string('fullname');
            $table->string('status')->nullable();
            $table->integer('preliminaries')->nullable();
            $table->integer('midterms')->nullable();
            $table->integer('finals')->nullable();
            $table->integer('final_grade')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};