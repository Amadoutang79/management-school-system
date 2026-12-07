<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePayment extends Model
{
    use HasFactory;

    public const METHODS = [
        'cash' => 'Espèces',
        'mobile_money' => 'Mobile money',
        'bank_transfer' => 'Virement bancaire',
        'card' => 'Carte bancaire',
    ];

    protected $fillable = [
        'school_fee_id',
        'student_id',
        'received_by',
        'amount',
        'paid_at',
        'method',
        'reference',
        'receipt_number',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (FeePayment $payment): void {
            if ($payment->receipt_number === null) {
                $payment->forceFill([
                    'receipt_number' => sprintf('REC-%s-%06d', now()->format('Y'), $payment->id),
                ])->saveQuietly();
            }
        });
    }

    public function fee(): BelongsTo
    {
        return $this->belongsTo(SchoolFee::class, 'school_fee_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
