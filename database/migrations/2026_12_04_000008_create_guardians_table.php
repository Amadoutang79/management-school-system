<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('profession')->nullable();
            $table->timestamps();
        });

        Schema::create('guardian_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('relationship')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unique(['guardian_id', 'student_id']);
        });

        DB::table('students')
            ->whereNotNull('guardian_name')
            ->orderBy('id')
            ->chunkById(100, function ($students): void {
                foreach ($students as $student) {
                    $guardianQuery = DB::table('guardians')->where('name', $student->guardian_name);

                    if ($student->guardian_phone === null) {
                        $guardianQuery->whereNull('phone');
                    } else {
                        $guardianQuery->where('phone', $student->guardian_phone);
                    }

                    $guardianId = $guardianQuery->value('id');

                    if ($guardianId === null) {
                        $guardianId = DB::table('guardians')->insertGetId([
                            'name' => $student->guardian_name,
                            'phone' => $student->guardian_phone,
                            'email' => $student->guardian_email,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('guardian_student')->insertOrIgnore([
                        'guardian_id' => $guardianId,
                        'student_id' => $student->id,
                        'relationship' => 'Parent ou tuteur',
                        'is_primary' => true,
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_student');
        Schema::dropIfExists('guardians');
    }
};
