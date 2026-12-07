<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollPayment extends Model
{
    use HasFactory;

    public const METHODS = [
        'bank_transfer' => 'Virement bancaire',
        'cash' => 'Espèces',
        'mobile_money' => 'Mobile money',
        'other' => 'Autre',
    ];

    protected $fillable = [
        'staff_member_id',
        'pay_period',
        'gross_salary',
        'deductions',
        'net_salary',
        'status',
        'paid_on',
        'payment_method',
        'reference',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'gross_salary' => 'decimal:2',
            'deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_on' => 'date',
        ];
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
