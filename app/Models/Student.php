<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'classroom_id',
        'birth_date',
        'gender',
        'address',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'status',
    ];

    protected static function booted(): void
    {
        static::created(function (Student $student): void {
            if ($student->registration_number === null) {
                $student->forceFill([
                    'registration_number' => sprintf('EL-%s-%06d', now()->format('Y'), $student->id),
                ])->saveQuietly();
            }
        });
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class)
            ->withPivot(['relationship', 'is_primary']);
    }

    public function averageGrade(): ?float
    {
        $averagesBySubject = $this->grades()
            ->join('subjects', 'grades.subject_id', '=', 'subjects.id')
            ->select('grades.subject_id', 'subjects.coefficient')
            ->selectRaw('AVG(grades.score) as subject_average')
            ->groupBy('grades.subject_id', 'subjects.coefficient')
            ->get();
        $coefficientTotal = (float) $averagesBySubject->sum('coefficient');

        if ($coefficientTotal === 0.0) {
            return null;
        }

        return $averagesBySubject->sum(
            fn ($subject) => (float) $subject->subject_average * (float) $subject->coefficient
        ) / $coefficientTotal;
    }
}
