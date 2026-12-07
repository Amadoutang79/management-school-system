<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use HasFactory;

    public const STATUSES = [
        'present' => 'Présent',
        'absent' => 'Absent',
        'late' => 'En retard',
        'left_early' => 'Départ anticipé',
    ];

    protected $fillable = ['student_id', 'date', 'status', 'justification'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
