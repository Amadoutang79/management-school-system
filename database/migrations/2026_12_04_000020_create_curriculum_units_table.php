<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('period', 100);
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->decimal('hours', 5, 2)->nullable();
            $table->text('learning_objectives');
            $table->longText('content');
            $table->text('assessment_methods')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamps();

            $table->index(['classroom_id', 'subject_id', 'school_year_id', 'sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_units');
    }
};
