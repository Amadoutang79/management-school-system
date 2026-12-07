<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CanteenMenu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'menu_date', 'description', 'price', 'servings_total'];

    protected function casts(): array
    {
        return [
            'menu_date' => 'date',
            'price' => 'decimal:2',
            'servings_total' => 'integer',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(CanteenOrder::class);
    }
}
