<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffLeave extends Model
{
    use HasFactory;

    public const TYPES = [
        'annual' => 'Congé annuel',
        'sick' => 'Congé maladie',
        'unpaid' => 'Congé sans solde',
        'maternity' => 'Congé maternité',
        'other' => 'Autre',
    ];

    protected $fillable = [
        'staff_member_id',
        'leave_type',
        'starts_on',
        'ends_on',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
