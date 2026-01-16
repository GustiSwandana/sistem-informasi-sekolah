<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('extracurricular_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year', 9);
            $table->unsignedTinyInteger('semester');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'extracurricular_id', 'academic_year', 'semester'], 'student_extracurricular_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_extracurriculars');
    }
};
