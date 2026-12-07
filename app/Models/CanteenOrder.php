<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CanteenOrder extends Model
{
    use HasFactory;

    protected $fillable = ['canteen_menu_id', 'student_id', 'quantity', 'amount_paid', 'status'];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'amount_paid' => 'decimal:2',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(CanteenMenu::class, 'canteen_menu_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
