<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('registration_number')->nullable()->unique();
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone', 30)->nullable();
            $table->string('guardian_email')->nullable();
            $table->string('status', 20)->default('active');
        });

        DB::table('students')->whereNull('registration_number')->orderBy('id')->chunkById(100, function ($students) {
            foreach ($students as $student) {
                DB::table('students')
                    ->where('id', $student->id)
                    ->update(['registration_number' => sprintf('EL-%s-%06d', now()->format('Y'), $student->id)]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'registration_number',
                'birth_date',
                'gender',
                'address',
                'guardian_name',
                'guardian_phone',
                'guardian_email',
                'status',
            ]);
        });
    }
};
